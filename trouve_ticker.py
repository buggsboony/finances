import yfinance as yf

def trouver_ticker(nom_entreprise):
    # Utilisation de Yahoo Finance pour la recherche
    recherche = yf.Ticker(nom_entreprise)

    print(f"Informations pour {nom_entreprise} :")
    print(recherche.info)

# exemple d'utilisation
trouver_ticker('Mersen')
