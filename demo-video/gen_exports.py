import random, math, sys, datetime
from openpyxl import Workbook
random.seed(20261226)
out=__import__('os').environ['DEMO_DATA']+'/'
SEAS=[.80,.78,.93,.90,.86,1.0,.82,.62,1.02,1.16,1.12,.97]
DEPS=['13','31','33','34','35','38','44','59','67','69','75','76','83','92','93']
CFG={
 'kyntus':{'RACC':(118400,1.0),'SAV':(61200,1.0),'PRESTA':(23800,1.0)},
 'tesseo':{'RACC':(47300,.92),'SAV':(26900,.95),'PRESTA':(9400,.9)},
}
MODES={'RACC':['Immeuble','Pavillon aérien','Pavillon souterrain','Raccordement long'],
 'SAV':['Diagnostic','Remplacement prise','Reprise soudure','Contrôle débit'],
 'PRESTA':['Mise en service','Audit réseau','Assistance']}
BASE={'RACC':(62,148),'SAV':(38,86),'PRESTA':(55,190)}
N={'kyntus':'ALPHA','tesseo':'BETA'}
for soc,types in CFG.items():
    for t,(n,k) in types.items():
        wb=Workbook(write_only=True); ws=wb.create_sheet('Export')
        ws.append(['REFERENCE','PERIODE','DATE','DEPARTEMENT','PRESTATION','TECHNICIEN','MATERIEL','TOTAL_BRUT','TOTAL'])
        grow=[1+.012*i*(1 if t!='SAV' else -.35) for i in range(12)]
        jit=[random.uniform(.93,1.07) for _ in range(12)]
        w=[SEAS[i]*grow[i]*jit[i] for i in range(12)]
        cnt=[round(n*x/sum(w)) for x in w]; cnt[-1]+=n-sum(cnt)
        lo,hi=BASE[t]; r=0
        for m in range(12):
            for _ in range(cnt[m]):
                r+=1
                b=round(random.triangular(lo,hi,lo+(hi-lo)*.35)*k,2)
                net=round(b*(1-random.choice([0,0,0,.03,.05,.08,.12])),2)
                mat=round(net*random.uniform(.12,.3),2) if t=='RACC' else 0
                ws.append([f'DEMO-{t[0]}{r:06d}',f'2026-M{m+1:02d}',f'{random.randint(1,28):02d}/{m+1:02d}/2026',random.choice(DEPS),random.choice(MODES[t]),f'TECH-{random.randint(1,180):03d}',mat,b,net])
        p=f'{out}{t}_{N[soc]}_2026.xlsx'; wb.save(p); print(p,r,flush=True)
