import requests
from bs4 import BeautifulSoup

# Define the URL for a specific ticker
ticker = "AAPL"
url = f"https://finance.yahoo.com/quote/{ticker}"

# Send a request and parse the HTML
response = requests.get(url, headers={"User-Agent": "Mozilla/5.0"})
soup = BeautifulSoup(response.text, "html.parser")

# Extract the stock price
price = soup.find("fin-streamer", {"data-field": "regularMarketPrice"}).text
print(f"{ticker} Current Price: {price}")
# Output: AAPL Current Price: 227.48
