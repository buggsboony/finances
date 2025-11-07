import yfinance as yf

import sys;

if ( len(sys.argv)< 2) :
    print("Indiquez ticker...")
    exit()

ticker_id=sys.argv[1]

print(f"ticker_id is '{ticker_id}'")

def analyse_entreprise(ticker):
    # Récupérer les données
    entreprise = yf.Ticker(ticker)

    # Récupérer les données financières
    revenus_df = entreprise.financials
    bpa = entreprise.info['forwardEps']  # BPA prévisionnel

    # Calculer le chiffre d'affaires
    chiffre_affaires = revenus_df.loc['Total Revenue'].iloc[0]

    # Extraire d'autres données
    benefice_net = revenus_df.loc['Net Income'].iloc[0]

    # Analyser et conclure
    conclusion = ""
    if chiffre_affaires < 0:
        conclusion += "L'entreprise a un chiffre d'affaires négatif. "
    if benefice_net < 0:
        conclusion += "L'entreprise a un bénéfice net négatif. "
    if chiffre_affaires > 0 and benefice_net > 0:
        conclusion += "L'entreprise est rentable avec des revenus positifs."

    print(f"{ticker} - Chiffre d'Affaires: {chiffre_affaires/1e6:.2f} M€, Bénéfice Net: {benefice_net/1e6:.2f} M€, BPA: {bpa:.2f}")
    print("Conclusion : " + conclusion)

# Exemple d'utilisation pour Fountaine Pajot
analyse_entreprise(ticker_id)  # Ticker à adapter pour la bourse française
# Recherche "Yahoo finance Fountaine Pajot ticker"
