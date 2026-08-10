import urllib.request
import json
import ssl
import os
from datetime import datetime, timedelta

ssl_context = ssl.create_default_context()
ssl_context.check_hostname = False
ssl_context.verify_mode = ssl.CERT_NONE

headers = {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
}

def fetch_yahoo_series(ticker):
    url = f"https://query1.finance.yahoo.com/v8/finance/chart/{ticker}?range=1y&interval=1d"
    req = urllib.request.Request(url, headers=headers)
    with urllib.request.urlopen(req, timeout=10, context=ssl_context) as resp:
        data = json.loads(resp.read().decode('utf-8'))
        result = data['chart']['result'][0]
        timestamps = result['timestamp']
        closes = result['indicators']['quote'][0]['close']
        
        series = {}
        for ts, cl in zip(timestamps, closes):
            if cl is not None:
                dt_str = datetime.fromtimestamp(ts).strftime('%Y-%m-%d')
                # Ignore weekend dates if any slip through in UTC time shifts
                dt_obj = datetime.strptime(dt_str, '%Y-%m-%d')
                if dt_obj.weekday() < 5: # 0-4 is Mon-Fri
                    series[dt_str] = float(cl)
        return series

def main():
    print("Fetching real historical market data...")
    # Saham & Campuran: IHSG (^JKSE)
    ihsg = fetch_yahoo_series("^JKSE")
    # Obligasi: Premier ETF Indonesia Sovereign Bond (XISI.JK)
    xisi = fetch_yahoo_series("XISI.JK")
    
    # Common trading dates between IHSG and XISI
    common_dates = sorted(list(set(ihsg.keys()).intersection(set(xisi.keys()))))
    print(f"Found {len(common_dates)} common trading dates between {common_dates[0]} and {common_dates[-1]}")
    
    # 1. Pasar Uang: Bank Indonesia Rate (BI Rate) compounding daily on trading days
    # BI Rate during 2025-2026: 6.00% (0.06 / year)
    bi_rate_annual = 0.06
    pu_nav = 1000.0
    pu_series = {}
    
    prev_date = None
    for dt_str in common_dates:
        dt_obj = datetime.strptime(dt_str, '%Y-%m-%d')
        if prev_date is not None:
            days_diff = (dt_obj - prev_date).days
            # Compound interest for days elapsed (including weekend accumulation onto next trading day)
            pu_nav *= (1 + (bi_rate_annual / 365.0) * days_diff)
        pu_series[dt_str] = pu_nav
        prev_date = dt_obj
        
    # 2. Obligasi: XISI.JK normalized to base 1000.00
    ob_base = xisi[common_dates[0]]
    ob_series = {dt: round((xisi[dt] / ob_base) * 1000.0, 2) for dt in common_dates}
    
    # 3. Saham & Campuran: ^JKSE normalized to base 1000.00
    sc_base = ihsg[common_dates[0]]
    sc_series = {dt: round((ihsg[dt] / sc_base) * 1000.0, 2) for dt in common_dates}
    
    # Format PU navs to 2 decimals
    pu_series = {dt: round(val, 2) for dt, val in pu_series.items()}
    
    # Write to database/seeders/data/historical_navs.csv
    target_csv = os.path.join(os.path.dirname(__file__), 'historical_navs.csv')
    with open(target_csv, 'w', encoding='utf-8') as f:
        f.write("asset_category,date,nav_value\n")
        
        # Write pasar_uang
        for dt in common_dates:
            f.write(f"pasar_uang,{dt},{pu_series[dt]:.2f}\n")
            
        # Write obligasi
        for dt in common_dates:
            f.write(f"obligasi,{dt},{ob_series[dt]:.2f}\n")
            
        # Write saham_campuran
        for dt in common_dates:
            f.write(f"saham_campuran,{dt},{sc_series[dt]:.2f}\n")
            
    print(f"Successfully wrote {len(common_dates)*3} rows to {target_csv}")

if __name__ == '__main__':
    main()
