import requests
from bs4 import BeautifulSoup

url = "https://finance.yahoo.com/markets/"
response = requests.get(url, headers={"User-Agent": "Mozilla/5.0"})
soup = BeautifulSoup(response.text, "html.parser")

# Function to extract indices data by region
def extract_indices(region_title):
    region_data = {}
    region_section = soup.find("h3", text=region_title)
    if region_section:
        table = region_section.find_next("table")
        for row in table.find_all("tr")[1:]:
            columns = row.find_all("td")
            if len(columns) >= 3:
                symbol = columns[0].get_text(strip=True)
                price = columns[2].get_text(strip=True)
                change = columns[3].get_text(strip=True)
                region_data[symbol] = {"Price": price, "Change": change}
    return region_data

# Extract indices data for different regions
americas_data = extract_indices("Americas")

# Display results
print("Americas Indices:")
for symbol, data in americas_data.items():
    print(f"{symbol}: Price = {data['Price']}, Change = {data['Change']}")
