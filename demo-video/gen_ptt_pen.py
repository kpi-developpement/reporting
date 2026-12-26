import random, sys
from openpyxl import Workbook
random.seed(77)
out=__import__('os').environ['DEMO_DATA']+'/'
DEPS=['13','31','33','34','35','38','44','59','67','69','75','76','83','92','93']
VILLES=['Valmont','Sainte-Orée','Port-Clair','Belleroche','Montfleury','Grand-Pré','Les Aubiers','Roquebrune-le-Lac','Clairval','Hautefontaine']
MOD=['Immeuble','Pavillon aérien','Pavillon souterrain','Raccordement long','Reprise soudure']
ETAT=['Terminé','Terminé','Terminé','Reporté','Échec']
PART=['Partenaire Nord','Partenaire Sud','Partenaire Ouest','Partenaire Est']
# chaque mois arrive avec d'autres noms de colonnes : le vrai problème que l'app résout
V=[ ['CODE_INTER','CODE_TECH','PARTENAIRE','VILLE','DEPARTEMENT','MODELE_INTER','DATE_RDV','ETAT','TOTAL'],
    ['ID RDV','User ID','Sous traitant','VILLE','DPT','modele inter','Date','Statut','NET ACTUEL'],
    ['idIntervention','CODE_TECH','ENTREPRISE','VILLE','DPT','MODELE_INTER','DATE DE DEMARRAGE','etat','TOTAL V1'] ]
for m in range(1,13):
    wb=Workbook(write_only=True); ws=wb.create_sheet('PTT'); H=V[(m-1)%3]; ws.append(H)
    n=random.randint(1500,2300)
    for i in range(n):
        ws.append([f'INT-{m:02d}{i+1:05d}',f'TECH-{random.randint(1,180):03d}',random.choice(PART),random.choice(VILLES),random.choice(DEPS),random.choice(MOD),f'{random.randint(1,28):02d}/{m:02d}/2026',random.choice(ETAT),round(random.uniform(48,310),2)])
    wb.save(f'{out}PTT_M{m:02d}_2026.xlsx')
MF=['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre']
def pen(m,name):
    wb=Workbook(write_only=True)
    r=wb.create_sheet('Résumé'); r.append([f'Pénalités {MF[m-1]} 2026'])
    mm=f'2026{m:02d}'
    a=wb.create_sheet('Audits tech'); a.append(['IDNT_RDV_INTR_AUDT','KYN','ANNEE_MOIS_RDV_RACC','CODE_DEPARTEMENT','EPI','EPC','Echelle','Responsabilite','nb_majeures','nb_critiques','Montant'])
    for i in range(46):
        c=random.choice([0,0,0,1]); j=0 if c else random.randint(1,3)
        a.append([f'AUD-{m:02d}{i+1:04d}',f'T-{random.randint(1,180):03d}',mm,random.choice(DEPS),random.choice(['OK','OK','NOK']),random.choice(['OK','NOK']),random.choice(['OK','OK','NOK']),'MT',j,c,random.choice([120,80,40]) if not c else 160])
    c=wb.create_sheet('Check-voisinage'); c.append(['AN_MOIS_TEXT','Intervention number','KYN','departement','typeIntervention','DATE_INTER','nombreVoisinsKO','codeCloture','motifContestation','Montant'])
    for i in range(38):
        c.append([f'{MF[m-1]} 2026',f'CHK-{m:02d}{i+1:04d}',f'T-{random.randint(1,180):03d}',random.choice(DEPS),random.choice(['Raccordement','SAV']),f'{random.randint(1,28):02d}/{m:02d}/2026',random.randint(1,4),random.choice(['Terminé','Échec']),'',random.choice([55,110,220])])
    f=wb.create_sheet('Malfaçons OI'); f.append(['Numéro','KYN','Sous-catégorie','Date de création','Dernier CR','Département','Délais','Montant'])
    for i in range(24): f.append([f'MAL-{m:02d}{i+1:04d}',f'T-{random.randint(1,180):03d}',random.choice(['Armoire','Coffret','Câble']),f'{random.randint(1,28):02d}/{m:02d}/2026','Clos',random.choice(DEPS),random.randint(1,20),random.choice([240,480])])
    e=wb.create_sheet('Expertises SAV'); e.append(['AUTO_Numéro_de_la_SIG','KYN','AUTO_Numéro_du_ticket','BAT_Numero intervention maint','BAT_Responsabilité finale'])
    for i in range(18): e.append([f'SIG-{m:02d}{i+1:04d}',f'T-{random.randint(1,180):03d}',f'TK-{random.randint(1000,9999)}',f'MNT-{random.randint(1000,9999)}','MT'])
    t=wb.create_sheet('Taux de coupures'); t.append(['MOIS_COLLECTION','Département','ID_TECH','IDNT_RDV','Nb_clients_coupes_rdv','Nb_clients_coupes_mois','Nb_rdv_mois','Taux_coupure','Montant'])
    for i in range(30): t.append([mm,random.choice(DEPS),f'T-{random.randint(1,180):03d}',f'RDV-{m:02d}{i+1:04d}',random.randint(1,3),random.randint(3,9),random.randint(30,90),f'{random.uniform(1,9):.1f}%',random.choice([55,110,220])])
    wb.save(f'{out}{name}')
pen(11,'Penalites_ALPHA_2026_11.xlsx'); pen(10,'Penalites_ALPHA_2026_10.xlsx')
