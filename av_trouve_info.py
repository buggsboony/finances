import requests

def obtenir_donnees_alpha_vantage(symbol):
    api_key = 'YOUR_API_KEY'  # Remplacez par votre clé API
    url = f'https://www.alphavantage.co/query?function=TIME_SERIES_DAILY&symbol={symbol}&apikey={api_key}'

    response = requests.get(url)
    data = response.json()

    if 'Time Series (Daily)' in data:
        print("Données disponibles :")
        for date, info in data['Time Series (Daily)'].items():
            print(f"{date}: {info}")
    else:
        print("Aucune donnée disponible ou symbole incorrect.")

# Exemple d'utilisation
obtenir_donnees_alpha_vantage('MRN.PA')  # Remplacez par un symbole correct si nécessaire.
