import requests

def rechercher_ticker_finnhub(nom_entreprise):
    api_key = 'YOUR_API_KEY'
    url = f"https://finnhub.io/api/v1/stock/symbol?exchange=EU&token={api_key}"

    response = requests.get(url)
    data = response.json()

    # Filtrer par nom d'entreprise
    for entreprise in data:
        if nom_entreprise.lower() in entreprise['description'].lower():
            print(f"{nom_entreprise} - Ticker: {entreprise['symbol']}")

# Exemple d'utilisation
rechercher_ticker_finnhub('Fountaine Pajot')
