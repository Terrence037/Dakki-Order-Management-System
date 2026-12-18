<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Dealer;
use App\Models\Product;
use App\Models\PurchaseOrder;

class DakkiHistoricalOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            // ================= SEPTEMBER 2026 (18 POs) =================
            ['18-0901','2026-09-07','Corpuz, Ellen R.','KIDAPAWAN','SPX',null,null,null,6818.00,23342.45,'PNB','2000000074','2026-12-02','Partially served',false,[
                [null,'PBM Queen Generic','60" x 75"',10,1572,5,'house'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',10,477,5,'house'],
                [null,'18x44 Body Pillow Colored','18" x 44"',5,549,5,'house'],
                [null,'8x40 Jumbo Bolster Colored','8" x 40"',5,538,5,'house'],
                [null,'13x18 Kiddie Character Pillow','13" x 18"',10,179,5,'outside'],
                [null,'20x30 Zoffty (Unpriced/Free)','20" x 30"',10,0,0,'house'],
            ]],
            ['18-0902','2026-09-07','ALBAO, VIRGINIA M','MATI','SPX',null,null,'2026-09-22',1566.00,7660.80,'BDO','2260041283','2026-11-26','PDC',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'18x44 Body Pillow Colored','18" x 44"',6,549,5,'house'],
            ]],
            ['18-0903','2026-09-07','Bustamante, Elsa A.','MONTEVISTA','SPX',null,null,'2026-09-17',1114.00,5437.80,'online',null,'2026-09-17','Served',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-0904','2026-09-10','LICAYAN, PRINCE LLOYD','TAGUM','SPX',null,null,'2026-09-29',1114.00,9292.50,'SecurityBank','623273','2026-12-03','PDC',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
                [null,'20x30 Couple Pillow Generic','20" x 30"',4,732,5,'house'],
                [null,'20x30 King Character Pattern','20" x 30"',5,320,5,'outside'],
                [null,'20x30 King Colored Plain','20" x 30"',5,352,5,'house'],
                [null,'2-in-1 Paper Bag (Sept Adjustment)','2-in-1 Big',10,63.16,5,'house'],
            ]],
            ['18-0905','2026-09-10','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX',null,null,'2026-09-28',225.00,3107.00,'BDO','571527','2027-01-27','PDC 1 month',false,[
                [null,'Paper Bag Medium (Palapad)','Medium',50,55,39.4727,'house'],
                [null,'Paper Bag Small (Pahaba)','Small',50,45,35.8889,'house'],
            ]],
            ['18-0906','2026-09-11','COSTE, IMELDA A.','IGACOS','SPX',null,null,'2026-09-17',904.00,6195.90,'online',null,null,'Online Payment',false,[
                [null,'Jumbo Bolster Colored','8" x 40"',6,538,5,'house'],
                [null,'Body Pillow Colored','18" x 44"',6,549,5,'house'],
            ]],
            ['18-0907','2026-09-14','AGTOTO, DENNIS L.','NORALA','SPX',null,null,'2026-09-23',1357.00,7820.40,'BDO / RCBC','141043','2026-11-20','Served (Rebates 1,480.71 + PDC 6,339.69)',false,[
                [null,'13x18 Kiddie Character Pillow','13" x 18"',25,179,5,'outside'],
                [null,'13x18 Kiddie Character Pillow (Addtl)','13" x 18"',5,179,5,'outside'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
            ]],
            ['18-0908','2026-09-15','SOLAIMAN, FLORIE','GEN. SANTOS CITY','SPX',null,null,'2026-10-22',3142.00,17326.10,'Penbank','5705171','2027-01-04','PDC',false,[
                ['94350','2-in-1 Teens Pillow - Neon Green','18" x 26"',6,477,5,'house'],
                ['22276','2-in-1 Teens Pillow - Royal Blue','18" x 26"',6,477,5,'house'],
                ['93393','2-in-1 Teens Pillow - Navy Blue','18" x 26"',6,477,5,'house'],
                ['24710','2-in-1 Teens Pillow - Rose Red','18" x 26"',6,477,5,'house'],
                [null,'King Pillow Character Panel Asstd','20" x 30"',10,359,5,'outside'],
                [null,'King Pillow Character Pattern Asstd','20" x 30"',10,320,5,'outside'],
            ]],
            ['18-0909','2026-09-16','ALIMA, ELSIE','DAVAO','SPX',null,null,'2026-09-22',1114.00,5437.80,'RCBC/Cashbond','1200105099','2026-10-21','Cashbond 4500 + Online 937.80',false,[
                ['94350','2-in-1 Teens Pillow - Neon Green','18" x 26"',2,477,5,'house'],
                ['22276','2-in-1 Teens Pillow - Royal Blue','18" x 26"',2,477,5,'house'],
                ['24710','2-in-1 Teens Pillow - Rose Red','18" x 26"',2,477,5,'house'],
                ['93393','2-in-1 Teens Pillow - Navy Blue','18" x 26"',6,477,5,'house'],
            ]],
            ['18-0910','2026-09-16','SALVAÑA, AMELIA','DAVAO','SPX',null,null,'2026-09-22',452.00,3129.30,'online',null,'2026-09-17','Bank deposit',false,[
                [null,'18x44 Body Pillow Colored','18" x 44"',6,549,5,'house'],
            ]],
            ['18-0911','2026-09-17','CLAUD, AMOR LANTICSE','DIGOS','SPX',null,null,'2026-09-22',2712.00,18909.75,null,null,null,'Partially served PDC',false,[
                [null,'King Pillow Generic Panel (Verses/Family)','20" x 30"',50,327,5,'house'],
                [null,'King Pillow Character Panel','20" x 30"',10,359,5,'outside'],
                [null,'King Pillow Character Pattern','20" x 30"',15,320,5,'outside'],
            ]],
            ['18-0912','2026-09-17','ORIAS, NELIA','MALITA','SPX',null,null,'2026-09-29',2982.00,14209.10,'PSBC','1570025643','2026-11-28','PDC 60 days',false,[
                [null,'PBM Queen Generic','60" x 75"',2,1572,5.6361,'house'],
                [null,'PBM Double Frozen (Unpriced)','54" x 75"',1,0,0,'outside'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
                [null,'20x30 Couple Pillow Generic','20" x 30"',4,732,5,'house'],
                [null,'20x30 King Character Pattern','20" x 30"',10,320,5,'outside'],
                [null,'Body Pillow Character Panel','16" x 40"',6,474,5,'outside'],
                [null,'Jumbo Pillow Character Panel (Unpriced)','7" x 36"',6,0,0,'outside'],
            ]],
            ['18-0913','2026-09-25','Corpuz, Ellen R.','KIDAPAWAN','SPX',null,null,'2026-10-22',2104.00,12346.20,null,null,null,'Corrected (incl. 6 Jumbo + 8 Body skipped in Excel SUM)',false,[
                [null,'Jumbo Bolster Colored','8" x 40"',6,538,5,'house'],
                [null,'18x44 Body Pillow Colored','18" x 44"',8,549,5,'house'],
                [null,'PBM Queen Generic','60" x 75"',3,1572,5,'house'],
                [null,'20x30 King Plain Colored','20" x 30"',8,352,5,'house'],
                [null,'20x30 King Character Pattern','20" x 30"',8,320,5,'outside'],
            ]],
            ['18-0914','2026-09-26','Ollano, Emelyn E.','SAN FRANCISCO','SPX',null,null,'2026-10-30',1114.00,2718.90,null,null,null,'PDC',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-0915','2026-09-29','SOLAIMAN, FLORIE','GEN. SANTOS CITY','SPX',null,null,'2026-10-22',0,2046.30,null,null,null,'Additional order',false,[
                [null,'20x30 King Character (HK & SpongeBob)','20" x 30"',6,359,5,'outside'],
            ]],
            ['18-0916','2026-09-29','Gabutero, Jean Ann Loryn L.','KIBLAWAN','SPX',null,null,'2026-10-08',1356.00,9120.00,'RBDI','1548877','2026-12-12','PDC 60 days',false,[
                [null,'20x30 King Character Pattern (HK)','20" x 30"',30,320,5,'outside'],
            ]],
            ['18-0917','2026-09-30','Santiago, Joy Roie D.','TAGUM','Southsea Cargo',null,null,'2026-11-20',0,25619.60,null,null,null,'Southsea Cargo',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',10,477,5,'house'],
                [null,'20x30 Couple Pillow Generic','20" x 30"',4,732,5,'house'],
                [null,'16x40 Body Pillow Character (Cars/Mickey/Pooh)','16" x 40"',6,549,5,'outside'],
                [null,'8x40 Jumbo Bolster Colored','8" x 40"',6,538,5,'house'],
                [null,'13x18 Kiddie Character (HK/Sofia/Pooh/SB/Mickey/Spidey)','13" x 18"',12,179,5,'outside'],
                [null,'Floor Cushion Black (Unpriced)','Standard',3,0,0,'house'],
                [null,'Nursing Pillow Dino (Unpriced)','Standard',2,0,0,'house'],
                [null,'King Pillow Character Panel (Cars/Pooh/HK)','20" x 30"',10,359,5,'outside'],
                [null,'Infant IPBM 4n1 Unicorn (Unpriced)','Infant',2,0,0,'house'],
                [null,'20x30 King Character Pattern','20" x 30"',10,320,5,'outside'],
                [null,'Throw Pillow Choco/Fuchsia (Unpriced)','Standard',6,0,0,'house'],
                [null,'Daflex Blue/Pink (Unpriced)','Standard',2,0,0,'house'],
                [null,'20x30 King Plain Colored','20" x 30"',6,352,5,'house'],
                [null,'13x18 Kiddie Character (Addtl)','13" x 18"',8,179,5,'outside'],
                [null,'Headrest Mickey/Minnie (Unpriced)','Standard',4,0,0,'outside'],
                [null,'Paper Bag Medium','Medium',10,45,26.0222,'house'],
                [null,'Paper Bag Small','Small',10,55,37.2364,'house'],
                [null,'2-in-1 Paper Bag','2-in-1 Big',10,75,42.7067,'house'],
                [null,'Paper Bag Big','Big',5,60,35.4167,'house'],
            ]],
            ['18-0918','2026-09-30','ASUMBRADO, ROSENI S.','DAVAO','SPX',null,null,'2026-10-28',452.00,3410.50,'online',null,'2026-10-26','Online',false,[
                [null,'20x30 King Character Panel (HK/Pooh/Btmn/Sofia/Spidey)','20" x 30"',10,359,5,'outside'],
            ]],

            // ================= OCTOBER 2026 (37 POs: 18-1001 to 18-1037) =================
            ['18-1001','2026-10-01','Santiago, Joy Roie D.','TAGUM','Southsea Cargo',null,null,'2026-11-20',0,1043.10,null,null,null,'Less Aug Rebate 841.44',false,[
                [null,'Body Pillow Plain (Fuchsia/Navy Blue)','18" x 44"',2,549,5,'house'],
            ]],
            ['18-1002','2026-10-01','ALBAO, VIRGINIA M','MATI','SPX',null,null,'2026-11-03',1114.00,6344.10,'BDO','2260041284','2027-01-09','Less Aug Rebate 234.00',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',14,477,5,'house'],
            ]],
            ['18-1003','2026-10-03','CELLONA, CHERRY','GLAN','SPX',null,null,'2026-10-29',3028.00,14956.80,'UCPB','2665344','2027-01-02','Served',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',24,477,5,'house'],
                [null,'13x18 Kiddie Character Pillow (12 boys, 12 girls)','13" x 18"',24,179,5,'outside'],
            ]],
            ['18-1004','2026-10-05','MERCED, TERESITA S.','TAGUM','SPX',null,null,'2026-11-03',2018.00,11584.30,'online',null,null,'Online Payment',false,[
                [null,'Kings Pattern 20x30','20" x 30"',10,320,5,'outside'],
                [null,'Kings Verses 20x30','20" x 30"',10,327,5,'house'],
                [null,'2-in-1 Teens Colored 18x26','18" x 26"',12,477,5,'house'],
            ]],
            ['18-1005','2026-10-06','LICAYAN, PRINCE LLOYD','TAGUM','SPX',null,null,'2026-10-21',452.00,2850.95,'SecurityBank','623274','2026-12-25','PDC',false,[
                ['95710','16x40 KT Sweet Life BP','16" x 40"',1,406,5,'outside'],
                [null,'16x40 Woodland Moments BP','16" x 40"',1,474,5,'outside'],
                ['95708','16x40 KT Bright Days BP','16" x 40"',1,474,5,'outside'],
                [null,'18x44 Body Pillow Colored','18" x 44"',3,549,5,'house'],
            ]],
            ['18-1006','2026-10-08','ESDRELON, ANGELITA','MATI','SPX',null,null,'2026-10-13',904.00,5437.80,'BDO','414581','2026-12-19','PDC',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-1007','2026-10-08','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX',null,null,'2026-10-21',3145.00,27189.00,'BDO','571527','2027-01-27','Partial PDC',false,[
                [null,'Colored King Pillow (Pink/Navy/Violet)','20" x 30"',30,352,5,'house'],
                [null,'20x30 Pattern Character Pillowcases (Vroom/Frozen/Spidey/Cats/Sponge)','20" x 30"',100,100,20,'outside'],
                [null,'13x18 Kiddie Character (Spidey/KT/Stitch/SB)','13" x 18"',48,179,5,'outside'],
                [null,'20x30 Panel Generic Verses Pillow','20" x 30"',20,327,5,'house'],
            ]],
            ['18-1008','2026-10-09','Mendoza, Michelle Irish G.','KIDAPAWAN','SPX',null,null,'2026-10-21',904.00,7372.39,'RBDI','574025','2026-12-27','Rebates 163.24 + Online 740.76',false,[
                [null,'Colored King Pillow (2 white, 18 asstd)','20" x 30"',20,352,5,'house'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
                ['95610','M - I Love Dakki Paper Bag - Medium','Medium',50,55,39.4727,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',50,60,35.4167,'house'],
            ]],
            ['18-1009','2026-10-09','JANITO, ALFREDO JR. P','MIDSAYAP','Flash','26-326/463',null,null,2228.00,10875.60,null,null,null,'Partial',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',24,477,5,'house'],
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',60,75,42.7333,'house'],
            ]],
            ['18-1010','2026-10-09','ABRENICA, AUREA B','MIDSAYAP','SPX',null,null,'2026-10-29',2045.00,8344.80,null,null,null,'Served',false,[
                ['96175','HW Clouds 2n1 King','20" x 30"',6,732,5,'house'],
                ['96176','Couple Love 2n1 King','20" x 30"',3,732,5,'house'],
                [null,'XO Love Bear 2n1 King','20" x 30"',3,732,5,'house'],
            ]],
            ['18-1011','2026-10-10','Gabutero, Jean Ann Loryn L.','KIBLAWAN','SPX',null,null,'2026-10-22',2228.00,16313.40,'RBDI','1548878','2026-12-26','PDC',false,[
                [null,'2-in-1 Teens Colored (Navy/Aqua/Rose/Royal/White)','18" x 26"',36,477,5,'house'],
            ]],
            ['18-1012','2026-10-10','FLORES, RAQUEL','DIGOS','Flash','26-316',null,'2026-11-06',2384.00,13657.20,'PSBANK','73470','2027-01-11','PDC',false,[
                [null,'20x30 Couple Pillow Generic','20" x 30"',4,732,5,'house'],
                [null,'2-in-1 Teens Colored (asstd except white)','18" x 26"',24,477,5,'house'],
            ]],
            ['18-1013','2026-10-10','Lu, Maria Isabel G.','BISLIG','SPX',null,null,'2026-10-13',517.50,4085.00,'online',null,null,'Online Payment (Overpayment 1073)',false,[
                ['95385','M - I Love Dakki Paper Bag - Big','Big',50,60,35.4167,'house'],
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',50,75,42.7333,'house'],
            ]],
            ['18-1014','2026-10-12','LAOANGEN, MERCEDES M.','KABACAN','Flash',null,null,'2026-11-07',2190.42,19710.60,'BDO','585463','2027-01-03','Less Rebates 1231.58',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',24,477,5,'house'],
                [null,'20x30 King Pattern Asstd (5 boys/5 girls)','20" x 30"',10,320,5,'outside'],
                [null,'20x30 King Colored Plain (asstd except white)','20" x 30"',10,352,5,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',30,60,35.4167,'house'],
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',30,75,42.7333,'house'],
            ]],
            ['18-1015','2026-10-13','Loquere, Ian Jake S.','KIDAPAWAN','Flash','402','2026-10-30','2026-11-25',11884.00,69623.55,null,null,null,'Fixed unit prices (734-763 typo corrected to catalog wholesale); Rebates 11,884',false,[
                [null,'2-in-1 King Couple Pillow Generic (Cloud Hearts/Give Love)','20" x 30"',12,732,5,'house'],
                [null,'2-in-1 Regular Character Pattern (KT/SB/Frozen/Spidey)','18" x 28"',24,523,5,'outside'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',48,477,5,'house'],
                ['94841','Body Pillow Character Panel (SB 3 Faces BP)','16" x 40"',6,474,5,'outside'],
                [null,'Body Pillow Character Pattern (KT/SB Buddies)','16" x 40"',16,406,5,'outside'],
                [null,'13x18 Kiddie Character Pillow (KT/SB)','13" x 18"',48,179,5,'outside'],
                [null,'King Character Panel (KT/SB)','20" x 30"',55,359,5,'outside'],
                [null,'King Character Pattern (KT/SB Buddies)','20" x 30"',45,320,5,'outside'],
            ]],
            ['18-1016','2026-10-15','BALLENAS, MARVIN','MATALAM','Flash','26-340',null,'2026-11-07',5145.00,33010.60,'online',null,'2026-11-20','Less Rebates 637.00',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'King Character Panel (KT/SB)','20" x 30"',10,359,5,'outside'],
                [null,'King Character Pattern (KT/SB)','20" x 30"',10,320,5,'outside'],
                [null,'Double PBM Character (6 boys/6 girls)','54" x 75"',12,1377,5,'outside'],
                [null,'Body Pillow Character Panel (3 boys/3 girls)','16" x 40"',6,474,5,'outside'],
                [null,'13x18 Kiddie Character Pillow','13" x 18"',12,179,5,'outside'],
            ]],
            ['18-1017','2026-10-17','JUGARAP, KATHY KIETH P.','TAGUM','Flash','26-324',null,'2026-11-18',44634.00,250663.20,null,null,null,'Fixed King Colored 532->352; Rebates 37,500',false,[
                [null,'King Colored Pillow (12pcs per color)','20" x 30"',100,352,5,'house'],
                [null,'Regular 2-in-1 Character (18 per design)','18" x 28"',200,523,5,'outside'],
                [null,'King 2-in-1 Couple Pillow (asstd)','20" x 30"',48,732,5,'house'],
                [null,'2-in-1 Teens Colored Pillow (24pcs per color)','18" x 26"',168,477,5,'house'],
                [null,'King 2-in-1 Couple Pillow (asstd #2)','20" x 30"',36,732,5,'house'],
            ]],
            ['18-1018','2026-10-19','PAMA, ANNA LIZA B.','TACURONG','Flash',null,null,'2026-11-16',2940.00,19011.36,'RCBC','9003927','2027-01-24','Fixed Teens 447->477; PDC',false,[
                [null,'2-in-1 Teens Colored Pillow (Green/Royal/Rose)','18" x 26"',18,477,5,'house'],
                [null,'King 2-in-1 Couple Pillow (2pcs each)','20" x 30"',6,732,5,'house'],
                [null,'Regular 2-in-1 Character (Mickey/Frozen/SB)','18" x 28"',6,523,5,'outside'],
                [null,'King Panel Generic (Verses/Family)','20" x 30"',10,327,5,'house'],
                [null,'King Colored Pillow','20" x 30"',21,352,5,'house'],
                ['95610','M - I Love Dakki Paper Bag - Medium','Medium',24,55,39.4727,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',24,60,35.4167,'house'],
            ]],
            ['18-1019','2026-10-19','LUCENO, RAQUEL C','DIGOS','Flash',null,null,'2026-11-16',742.00,5386.50,null,null,null,'Fixed mislinked Flores rows -> real 60pc order',false,[
                ['95385','M - I Love Dakki Paper Bag - Big','Big',25,60,35.4167,'house'],
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',25,75,42.7333,'house'],
                [null,'King Colored Pillow','20" x 30"',10,352,5,'house'],
            ]],
            ['18-1020','2026-10-20','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','Flash','26-359',null,'2026-11-19',0,27189.00,'BDO','571527','2027-01-27','PDC',false,[
                [null,'2-in-1 Teens Colored Pillow (10 per color)','18" x 26"',60,477,5,'house'],
                [null,'Jumbo Bolster Colored (Navy/Royal/Pink)','8" x 40"',15,538,5,'house'],
                [null,'Body Pillow Colored (Green/Violet)','18" x 44"',12,549,5,'house'],
            ]],
            ['18-1021','2026-10-21','CORDERO, ELVIRA','MIDSAYAP','Flash','387/388','2026-10-29','2026-11-16',1200.00,8602.50,'online',null,'2026-11-12','Online',false,[
                [null,'King 2-in-1 Couple Pillow (4pcs each)','20" x 30"',12,732,5,'house'],
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',6,75,42.7333,'house'],
            ]],
            ['18-1022','2026-10-21','SACCO, JUNALYN M.','PARANG','Flash','341','2026-10-23','2026-11-14',3100.36,14977.70,null,null,null,'Less Rebate 665.64',false,[
                [null,'20x30 Colored Plain','20" x 30"',10,352,5,'house'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'Jumbo Bolster Colored (Navy/Green)','8" x 40"',6,538,5,'house'],
                [null,'Body Pillow Colored (Green/Navy)','18" x 44"',6,549,5,'house'],
            ]],
            ['18-1023','2026-10-21','FLORES, RAQUEL','DIGOS','Flash',null,null,'2026-11-06',1600.00,8344.80,'PSBANK','73470',null,'PDC',false,[
                [null,'Body Pillow Colored (2pcs per color)','18" x 44"',16,549,5,'house'],
            ]],
            ['18-1024','2026-10-21','Fernandez, Ma. Julie A.','MIDSAYAP','Flash','488','2026-11-09','2026-11-25',3479.00,19448.84,null,null,null,'Served',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'20x30 Colored Plain','20" x 30"',12,352,5,'house'],
                [null,'Regular 2-in-1 Character (KT/Frozen/SB/Spidey)','18" x 28"',8,523,5,'outside'],
                [null,'King Pillow Panel (SB/KT)','20" x 30"',8,359,5,'outside'],
                [null,'King Pillow Pattern (McQueen/Mickey/Spidey)','20" x 30"',8,320,5,'outside'],
                ['80960','M - I Love Dakki Paper Bag - Small','Small',6,45,35.8889,'house'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',6,75,42.7333,'house'],
                ['95610','M - I Love Dakki Paper Bag - Medium','Medium',6,55,39.4727,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',6,60,35.4167,'house'],
            ]],
            ['18-1025','2026-10-22','Layson, Mary Jean C.','TACURONG','Flash','26-365',null,'2026-11-05',1514.00,5437.80,null,null,null,'Less Rebates 583.80',false,[
                [null,'King 2-in-1 Couple Pillow (Hubby/Sweet-tea)','20" x 30"',4,732,5,'house'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-1026','2026-10-22','Lu, Maria Isabel G.','BISLIG','Flash','429','2026-11-03','2026-11-16',1356.00,9365.10,null,null,null,'Partial (Overpayment 1073)',false,[
                [null,'King 2-in-1 Couple Pillow (Hubby Wifey)','20" x 30"',20,732,5,'house'],
                [null,'King Panel Generic (Verses)','20" x 30"',40,327,5,'house'],
                [null,'Body Pillow Colored (Purple/Navy/Pink)','18" x 44"',12,549,5,'house'],
            ]],
            ['18-1027','2026-10-22','Madamba, David B.','PIGCAWAYAN','SPX','619','2026-11-24',null,0,0,null,null,null,'Unserved / Pending',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',36,477,5,'house'],
                [null,'King Pillow Panel Asstd (KT/SB)','20" x 30"',10,359,5,'outside'],
                [null,'King Pillow Pattern Asstd','20" x 30"',10,320,5,'outside'],
                [null,'Body Pillow Character Panel','16" x 40"',6,474,5,'outside'],
                [null,'Body Pillow Character Pattern','16" x 40"',6,406,5,'outside'],
                [null,'Jumbo Bolster Character Panel','7" x 36"',6,421,5,'outside'],
                [null,'Jumbo Bolster Character Pattern','7" x 36"',6,392,5,'outside'],
            ]],
            ['18-1028','2026-10-23','IGHOT, JANETH N','POLOMOLOK','SPX','26-486',null,null,0,0,null,null,null,'Unserved',false,[
                [null,'King Pillow Panel (10 KT Face Blue, 10 SB Gento)','20" x 30"',20,359,5,'outside'],
            ]],
            ['18-1029','2026-10-23','PAREÑO, MA. GRESILDA P.','POLOMOLOK','Flash','621','2026-11-19','2026-12-02',0,0,null,null,null,'Shipped Dec 2',false,[
                [null,'13x18 Kiddie Character (SB/KT)','13" x 18"',12,179,5,'outside'],
            ]],
            ['18-1030','2026-10-23','CLAUD, AMOR LANTICSE','DIGOS','Flash','26-367',null,null,3899.00,19032.30,null,null,null,'Served',false,[
                [null,'2-in-1 Teens Colored Pillow (6pcs per color)','18" x 26"',42,477,5,'house'],
            ]],
            ['18-1031','2026-10-24','PRADO, MABEL O.','DAVAO','Flash','26-362',null,'2026-11-03',557.00,2718.90,null,null,null,'Partial',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
                [null,'Overfilled Colored King Pillow','19" x 29"',10,372,5,'house'],
                [null,'King Generic Panel Pillow','20" x 30"',10,327,5,'house'],
                [null,'Body Pillow Pattern Asstd','16" x 40"',6,406,5,'outside'],
            ]],
            ['18-1032','2026-10-24','ABRENICA, AUREA B','MIDSAYAP','Flash','26-351',null,'2026-10-29',2045.00,6179.00,null,null,null,'Served',false,[
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',60,75,42.7333,'house'],
                [null,'M - I Love Dakki Paper Bag - Medium','Medium',50,55,39.4727,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',50,60,35.4167,'house'],
            ]],
            ['18-1033','2026-10-26','COSTE, IMELDA A.','IGACOS','Flash','26-364',null,'2026-11-09',1226.00,7076.55,null,null,null,'Served',false,[
                [null,'Body Pillow Colored','18" x 44"',6,549,5,'house'],
                [null,'Double PBM Colored','54" x 75"',3,1385,5,'house'],
            ]],
            ['18-1034','2026-10-26','SALVAÑA, AMELIA','DAVAO','Flash',null,null,'2026-11-14',452.00,3344.00,'online',null,'2026-11-11','Online (incl. 1 Kiddie in SKU sheet)',false,[
                [null,'Colored King Pillow','20" x 30"',10,352,5,'house'],
            ]],
            ['18-1035','2026-10-28','GONZALES, ROSE','BAYUGAN','Flash',null,null,'2026-11-19',852.00,4759.50,'online',null,'2026-11-20','Fixed hardcoded 5368/5099.60 -> SKU 5010/4759.50',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
                ['91797','13x18 Kiddie Happy Friends','13" x 18"',12,179,5,'outside'],
            ]],
            ['18-1036','2026-10-29','Madamba, David B.','MIDSAYAP','Flash','470','2026-11-09','2026-11-19',1173.00,7739.00,null,null,null,'Served',false,[
                [null,'King Pillow Panel (5 boys/5 girls)','20" x 30"',10,359,5,'outside'],
                [null,'King Pillow Pattern (5 boys/5 girls)','20" x 30"',10,320,5,'outside'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',30,75,42.7333,'house'],
            ]],
            ['18-1037','2026-10-30','Layson, Mary Jean C.','TACURONG','Flash','479/623','2026-11-23',null,0,8219.40,null,null,null,'Partial',false,[
                [null,'Overfilled Colored Pillow','19" x 29"',10,372,5,'house'],
                [null,'King Generic Panel (Animals/Trip)','20" x 30"',20,327,5,'house'],
            ]],

            // ================= NOVEMBER 2026 (43 POs: 18-1101 to 18-1143) =================
            ['18-1101','2026-11-03','Corpuz, Ellen R.','KIDAPAWAN','SPX','579','2026-11-17','2026-11-17',0,23243.45,null,null,null,'Served',false,[
                [null,'King 2-in-1 Couple Pillow (Mickey & Minnie)','20" x 30"',16,732,5,'outside'],
                [null,'King Size Character (5 girls/5 boys)','20" x 30"',10,320,5,'outside'],
                [null,'Teens 2-in-1 Colored Pillow','18" x 26"',18,477,5,'house'],
            ]],
            ['18-1102','2026-11-04','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX','508','2026-11-12',null,0,44757.25,null,null,null,'Served',false,[
                [null,'Body Pillowcase / Bolster Pillowcase / Backrest / Chairpad (Bundle)','Standard',105,379.4286,52.6249,'house'],
                [null,'2-in-1 Paper Bag','2-in-1 Big',200,75,42.7333,'house'],
                [null,'King Size Paper Bag','Big',200,60,35.4167,'house'],
                [null,'Small Paper Bag','Small',100,45,35.8889,'house'],
                [null,'Medium Paper Bag','Medium',200,55,39.4727,'house'],
            ]],
            ['18-1103','2026-11-04','Formoso, Ell B.','IGACOS','SPX','622','2026-11-19','2026-12-01',0,21018.75,null,null,null,'Served',false,[
                [null,'16x16 Colored Throw Pillow','16" x 16"',110,275,40,'house'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',50,75,42.7333,'house'],
                [null,'M - I Love Dakki Paper Bag - Small','Small',25,45,35.8889,'house'],
            ]],
            ['18-1104','2026-11-04','LICAYAN, PRINCE LLOYD','TAGUM','SPX','474','2026-11-09','2026-12-04',0,5700.00,null,null,null,'Less Rebate 4178.81',false,[
                [null,'Teens 2-in-1 Colored Pillow','18" x 26"',6,477,5,'house'],
                [null,'Teens 2-in-1 Character Pillow (KT/SB/Frozen)','18" x 28"',6,523,5,'outside'],
            ]],
            ['18-1105','2026-11-05','Opong, Dalia D.','DON MARCELINO','SPX','476','2026-11-09','2026-11-16',0,6976.80,null,null,null,'Less Rebates 2464.91',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',12,612,5,'house'],
            ]],
            ['18-1106','2026-11-05','FLORES, RAQUEL','DIGOS','SPX','475','2026-11-09','2026-11-18',2228.00,13953.60,null,null,null,'Served',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',24,612,5,'house'],
            ]],
            ['18-1107','2026-11-06','BRAVO, VICENTE JR. B','DIGOS','SPX','480','2026-11-09','2026-11-19',0,67655.20,null,null,null,'Served',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',48,612,5,'house'],
                [null,'Teens 2-in-1 Character Pillow (10pcs per design)','18" x 28"',80,523,5,'outside'],
            ]],
            ['18-1108','2026-11-07','IGHOT, JANETH N','POLOMOLOK','SPX','486','2026-11-10','2026-12-03',0,4081.20,null,null,null,'Served',false,[
                [null,'13x18 Kiddie Character (SB/KT/Pooh)','13" x 18"',24,179,5,'outside'],
            ]],
            ['18-1109','2026-11-07','LAOANGEN, MERCEDES M.','KABACAN','SPX','489','2026-11-10',null,0,17861.90,null,null,null,'Partial',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',24,612,5,'house'],
                [null,'Body Pillow Plain Dark Colors','18" x 44"',6,549,5,'house'],
                [null,'Body Pillow Character Pattern (Mickey/KT)','16" x 40"',10,406,5,'outside'],
            ]],
            ['18-1110','2026-11-09','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX','592','2026-11-21','2026-12-02',2360.00,15960.00,null,null,null,'Fixed duplicate link -> real 40pc order',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',28,612,5,'house'],
                [null,'Overfilled Colored Pillow','19" x 29"',12,372,5,'house'],
            ]],
            ['18-1111','2026-11-09','Lu, Maria Isabel G.','BISLIG','SPX','818',null,null,0,0,null,null,null,'Unserved',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',24,612,5,'house'],
            ]],
            ['18-1112','2026-11-09','Santiago, Joy Roie D.','TAGUM','Southsea Cargo',null,null,null,0,0,null,null,null,'c/o Dapitan South Sea',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',12,612,5,'house'],
                [null,'2-in-1 Teens 18x28 Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'13x18 Kiddie Character (24 boys, 24 girls)','13" x 18"',48,179,5,'outside'],
                [null,'Body Pillow Plain (Navy Blue)','18" x 44"',3,549,5,'house'],
            ]],
            ['18-1113','2026-11-10','ASUMBRADO, ROSENI S.','DAVAO','SPX','538','2026-11-13','2026-12-02',452.00,3410.50,null,null,null,'c/o Alejandra Suralta',false,[
                [null,'20x30 King Pillow Character Pattern (5 boys/5 girls)','20" x 30"',10,359,5,'outside'],
                [null,'King Size Pillowcase Character (Unpriced)','20" x 30"',20,0,0,'outside'],
                [null,'Body Pillowcase Dark Color (Unpriced)','16" x 40"',2,0,0,'house'],
            ]],
            ['18-1114','2026-11-10','ASUMBRADO, ROSENI S.','DAVAO','SPX','539','2026-11-13','2026-12-02',452.00,3410.50,null,null,null,'Served',false,[
                [null,'20x30 King Pillow Character Panel (5 boys/5 girls)','20" x 30"',10,359,5,'outside'],
            ]],
            ['18-1115','2026-11-10','GUMAYAO, SHERYL','DAVAO','SPX','540','2026-11-13','2026-12-10',0,5614.50,null,null,null,'Served',false,[
                [null,'20x30 Couple Pillow Asstd','20" x 30"',4,732,5,'house'],
                [null,'PBM Queen Colored (Navy/Royal Blue)','60" x 75"',2,1491,5,'house'],
            ]],
            ['18-1116','2026-11-12','Caralde, Rhoxanne N.','BUNAWAN','SPX','543','2026-11-13',null,0,0,null,null,null,'Pending',false,[
                [null,'Body Pillow Pattern (Cars/Mickey/Frozen/Stitch)','16" x 40"',8,406,5,'outside'],
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',8,612,5,'house'],
            ]],
            ['18-1117','2026-11-12','ARPILLEDA, MARY JANE','LANUZA','SPX','536/7047235816526','2026-11-17',null,0,0,null,null,null,'Abel Mary Jane',false,[
                [null,'Jumbo Bolster Colored','8" x 40"',6,538,5,'house'],
                [null,'King Panel Pillowcase (2pcs/design)','20" x 30"',24,235,20,'outside'],
                [null,'Mega King White','20" x 36"',4,578,5,'house'],
            ]],
            ['18-1118','2026-11-13','Lu, Maria Isabel G.','BISLIG','SPX',null,null,null,0,0,null,null,null,'Cancelled Order',true,[
                [null,'King Character Pattern (Sofia/Stitch/Pooh/Mickey)','20" x 30"',40,320,5,'outside'],
            ]],
            ['18-1119','2026-11-13','FLORES, RAQUEL','DIGOS','SPX','578','2026-12-11','2026-12-10',0,34671.20,null,null,null,'Served',false,[
                [null,'20x30 Couple Pillow (King & Queen/Mommy & Daddy)','20" x 30"',8,732,5,'house'],
                [null,'2-in-1 Teens Colored (6 per color)','18" x 26"',36,477,5,'house'],
                [null,'Jumbo Bolster Colored','8" x 40"',6,538,5,'house'],
                [null,'King Character Pattern (Mickey)','20" x 30"',10,320,5,'outside'],
                [null,'King Colored Asstd','20" x 30"',20,352,5,'house'],
            ]],
            ['18-1120','2026-11-13','NACUA, MELANIE Q','BANSALAN','SPX','581','2026-11-17','2026-12-03',0,31369.00,null,null,null,'Less Rebates 1731.75',false,[
                [null,'King Character Pattern Asstd','20" x 30"',70,320,5,'outside'],
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',8,612,5,'house'],
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-1121','2026-11-14','AMISTAD, VEVERICIA C','DAVAO','SPX',null,null,null,0,0,null,null,null,'Fixed "S" formula in SKU Nov H356',false,[
                [null,'King Colored Asstd except white','20" x 30"',10,352,5,'house'],
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',30,477,5,'house'],
            ]],
            ['18-1122','2026-11-14','GALAGALA, LEONORA P.','NABUNTURAN','SPX','602','2026-11-18',null,0,7558.20,null,null,null,'Served',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'19x29 Overfilled Colored Pillow','19" x 29"',6,372,5,'house'],
            ]],
            ['18-1123','2026-11-16','GOMEZ, AIREN C','ISULAN','SPX','651/650','2026-11-24',null,0,20870.25,null,null,null,'Served',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'King Character Panel (KT/SB)','20" x 30"',10,359,5,'outside'],
                [null,'King Character Pattern Asstd','20" x 30"',10,320,5,'outside'],
                [null,'2-in-1 Teens 18x28 Character Pillow','18" x 28"',16,523,5,'outside'],
                [null,'Body Pillow Colored','18" x 44"',6,549,5,'house'],
                [null,'Jumbo Pillow Colored','8" x 40"',6,538,5,'house'],
            ]],
            ['18-1124','2026-11-17','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX','624','2026-11-20',null,0,0,null,null,null,'Fixed King Pattern 820->320 wholesale',false,[
                [null,'King Generic Panel (Verses)','20" x 30"',30,327,5,'house'],
                [null,'13x18 Kiddie Character (Hello Kitty 7 designs)','13" x 18"',35,179,5,'outside'],
                [null,'13x18 Kiddie Character (SpongeBob 7 designs)','13" x 18"',35,179,5,'outside'],
                [null,'King Pillow Character Pattern (SB/KT)','20" x 30"',20,320,5,'outside'],
                ['95732','2-in-1 Reg Character (SB Buddies)','18" x 28"',6,523,5,'outside'],
                ['93743','Body Pillow Character Pattern (SB Buddies)','16" x 40"',2,406,5,'outside'],
                ['95708','Body Pillow Character Panel (KT Bright Days)','16" x 40"',1,474,5,'outside'],
                ['93737','Jumbo Bolster Character Pattern (SB Buddies)','7" x 36"',2,392,5,'outside'],
                ['96114','Jumbo Bolster Character Panel (KT Lovely Me)','7" x 36"',1,421,5,'outside'],
            ]],
            ['18-1125','2026-11-17','BONIAO, FERDINAND','TANDAG','SPX','625','2026-11-19',null,0,0,null,null,null,'Less Rebate 14,751.85',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',96,477,5,'house'],
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',16,612,5,'house'],
                [null,'King Character Pattern Pillow','20" x 30"',60,320,5,'outside'],
                [null,'Jumbo Pillow Colored','8" x 40"',24,538,5,'house'],
            ]],
            ['18-1126','2026-11-18','LICAYAN, PRINCE LLOYD','TAGUM','SPX','600','2026-11-19','2026-11-19',0,2040.60,null,null,null,'Served',false,[
                [null,'13x18 Kiddie Character (7 KT, 5 SB/Paw)','13" x 18"',12,179,5,'outside'],
                [null,'4n1 Infant Set Unisex (Unpriced)','Infant',1,0,0,'house'],
            ]],
            ['18-1127','2026-11-18','ASTUDILLO, MARIA CORAZON O.','KIDAPAWAN','SPX','668','2026-11-23',null,0,0,null,null,null,'Pending',false,[
                [null,'13x18 Kiddie Character (12 boys, 12 girls)','13" x 18"',24,179,5,'outside'],
                [null,'Overfilled Colored Pillow','19" x 29"',12,372,5,'house'],
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',6,477,5,'house'],
            ]],
            ['18-1128','2026-11-18','Layson, Mary Jean C.','TACURONG','SPX','669','2026-11-23','2026-12-04',0,8139.30,null,null,null,'Fixed Gross link -> 9,144.00',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',12,612,5,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',30,60,35.4167,'house'],
            ]],
            ['18-1129','2026-11-19','MIER, HELEN F.','JOSE ABAD SANTOS','SPX','638','2026-11-23','2026-12-10',0,14848.50,null,null,null,'Served',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',6,477,5,'house'],
                [null,'2-in-1 Regular Character','18" x 28"',6,523,5,'outside'],
                [null,'PBM Full Double Colored','54" x 75"',2,1385,5,'house'],
                [null,'King Character Panel (5 boys/5 girls)','20" x 30"',10,359,5,'outside'],
                [null,'King Generic Panel (Verses & Animals)','20" x 30"',10,327,5,'house'],
            ]],
            ['18-1130','2026-11-19','PEREZ, JUDITH L.','PANABO','SPX','640','2026-11-23','2026-12-04',0,26664.60,null,null,null,'Fixed #VALUE! on Body Pillow Pattern (406); Less Rebates 2,377.89',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',24,477,5,'house'],
                [null,'13x18 Kiddie Character (6 boys, 6 girls)','13" x 18"',12,179,5,'outside'],
                [null,'Body Pillow Character Pattern (Sofia/Mickey)','16" x 40"',12,406,5,'outside'],
                [null,'King Character Pattern Asstd','20" x 30"',30,320,5,'outside'],
            ]],
            ['18-1131','2026-11-20','WAMELDA, MARITESS A.','MALITA','SPX',null,null,'2026-12-12',0,13594.50,null,null,null,'Less Rebates 698.96',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',30,477,5,'house'],
            ]],
            ['18-1132','2026-11-21','ZETA, ELISA S.','MATANAO','SPX','717','2026-11-23','2026-12-02',0,5437.80,null,null,null,'Served',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-1133','2026-11-23','Formoso, Ell B.','IGACOS','SPX','719','2026-11-24',null,0,5437.80,null,null,null,'Fixed Net link -> 8,162.40 in SKU',false,[
                [null,'13x18 Kiddie Character (Princess/Cars/Stitch/Spidey/KT/SB)','13" x 18"',48,179,5,'outside'],
            ]],
            ['18-1134','2026-11-23','FLORES, RAQUEL','DIGOS','SPX','718','2026-11-24','2026-12-10',0,2040.60,null,null,null,'Served',false,[
                [null,'13x18 Kiddie Character (Cars/Spidey/Minnie)','13" x 18"',12,179,5,'outside'],
            ]],
            ['18-1135','2026-11-24','ALBAO, VIRGINIA M','MATI','SPX','720','2026-11-24',null,0,0,null,null,null,'Pending',false,[
                [null,'13x18 Kiddie Character (asstd boys)','13" x 18"',12,179,5,'outside'],
                [null,'13x18 Kiddie Character (asstd girls)','13" x 18"',12,179,5,'outside'],
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',24,477,5,'house'],
            ]],
            ['18-1136','2026-11-25','Santiago, Joy Roie D.','TAGUM','Southsea Cargo',null,null,null,0,0,null,null,null,'c/o Dapitan South Sea',false,[
                [null,'13x18 Kiddie Character (Paw/KT/SB)','13" x 18"',28,179,5,'outside'],
            ]],
            ['18-1137','2026-11-25','PELONIO, GINA JADRAQUE','DIGOS','SPX',null,null,null,0,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow (4 per color)','18" x 26"',24,477,5,'house'],
            ]],
            ['18-1138','2026-11-26','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX','772',null,'2026-12-12',0,6121.80,null,null,null,'Served',false,[
                [null,'13x18 Kiddie Character (Paw Patrol/Ninja Turtles)','13" x 18"',36,179,5,'outside'],
            ]],
            ['18-1139','2026-11-27','AGTOTO, DENNIS L.','NORALA','SPX','767',null,null,0,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'Queen PBM Colored - Royal Blue','60" x 75"',2,1491,5,'house'],
            ]],
            ['18-1140','2026-11-27','QUIJANO, JOSEPHINE D.','MALITA','SPX',null,null,'2026-12-10',0,7317.40,null,null,null,'Teofilo Josephine',false,[
                [null,'13x18 Kiddie Character Asstd','13" x 18"',12,179,5,'outside'],
                [null,'Body Pillow Colored','18" x 44"',6,549,5,'house'],
                [null,'M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',50,75,42.7333,'house'],
            ]],
            ['18-1141','2026-11-27','WAMELDA, MARITESS A.','MALITA','SPX',null,null,'2026-12-12',0,13594.50,null,null,null,'Served',false,[
                [null,'2-in-1 Teens 18x26 Colored Pillow','18" x 26"',30,477,5,'house'],
            ]],
            ['18-1142','2026-11-28','IGHOT, JANETH N','POLOMOLOK','SPX','486',null,null,0,0,null,null,null,'Added to Nov totals (was missed by SUM 8:48)',false,[
                [null,'20x30 King Character Panel (SB/KT/Stitch/Frozen/Spidey)','20" x 30"',60,359,5,'outside'],
                [null,'2-in-1 Paper Bag','2-in-1 Big',15,75,42.7333,'house'],
                [null,'King Size Paper Bag','Big',15,60,35.4167,'house'],
            ]],
            ['18-1143','2026-11-30','Mendoza, Michelle Irish G.','KIDAPAWAN','SPX','905',null,null,0,0,null,null,null,'Added to Nov totals (was missed by SUM 8:48)',false,[
                [null,'2-in-1 Teens King Colored Pillow (dark colors)','20" x 30"',4,612,5,'house'],
                [null,'Body Pillow Colored (dark colors)','18" x 44"',6,549,5,'house'],
                [null,'20x30 King Character Panel (Spidey/Frozen/Stitch/Pooh/HK/SB)','20" x 30"',10,359,5,'outside'],
            ]],

            // ================= DECEMBER 2026 (28 POs: Dec 1–15, PDF Corrected) =================
            ['18-1201','2026-12-01','CORDERO, ELVIRA','MIDSAYAP','SPX','832',null,null,1494.00,0,'online',null,null,'Corrected Dec paper bag rate (59/56.05)',false,[
                [null,'20x30 King Character Panel (SB/KT/Frozen)','20" x 30"',20,359,5,'outside'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',10,59,5,'house'],
                [null,'13x18 Kiddie Character (Paw Patrol/KT)','13" x 18"',24,179,5,'outside'],
            ]],
            ['18-1202','2026-12-01','ORTIZ, RODOLFO B','DAVAO','SPX','833',null,null,1009.00,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',6,612,5,'house'],
                [null,'King Colored Pillow','20" x 30"',10,352,5,'house'],
            ]],
            ['18-1203','2026-12-01','Bustamante, Elsa A.','MONTEVISTA','SPX','830/891',null,null,1114.00,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
                [null,'2-in-1 Character (Frozen/HK Pink Ribbon)','18" x 28"',6,523,5,'outside'],
            ]],
            ['18-1204','2026-12-01','ABRENICA, AUREA B','MIDSAYAP','SPX','856',null,null,2713.00,0,null,null,null,'Corrected Body Pillow 549 & Dec paper bags (91704@66, 95610@51)',false,[
                [null,'13x18 Kiddie Character (12 boys, 12 girls)','13" x 18"',24,179,5,'outside'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',18,477,5,'house'],
                [null,'Body Pillow Colored','18" x 44"',4,549,5,'house'],
                [null,'Jumbo Pillow Colored','8" x 40"',2,538,5,'house'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',12,66,5,'house'],
                ['95610','M - I Love Dakki Paper Bag - Medium','Medium',12,51,5,'house'],
            ]],
            ['18-1205','2026-12-01','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX',null,null,'2026-12-10',2712.00,12038.40,null,null,null,'Served',false,[
                [null,'King Colored (1173/1182/25417/1172/94156/1174/1622)','20" x 30"',36,352,5,'house'],
            ]],
            ['18-1206','2026-12-01','JUGARAP, KATHY KIETH P.','TAGUM','SPX','26-324',null,null,0,0,null,null,null,'Pending',false,[
                [null,'Regular 2-in-1 Character (10 per design)','18" x 28"',84,523,5,'outside'],
                [null,'Teens 2-in-1 Colored Pillow (10 per color)','18" x 26"',60,477,5,'house'],
            ]],
            ['18-1207','2026-12-03','ESDRELON, ANGELITA','MATI','SPX','886',null,null,2687.00,0,null,null,null,'Pending',false,[
                [null,'Teens 2-in-1 Colored Pillow','18" x 26"',12,477,5,'house'],
                [null,'2-in-1 King Colored Pillow','20" x 30"',12,612,5,'house'],
                [null,'Body Pillow Character (girls design)','16" x 40"',6,406,5,'outside'],
            ]],
            ['18-1208','2026-12-03','ONO, FLAVIANA','MALITA','SPX',null,null,null,2314.00,0,null,null,null,'Pillowcases & Nursing Pillow unpriced',false,[
                [null,'Teens 2-in-1 Colored Pillow','18" x 26"',18,477,5,'house'],
                [null,'PBM Double (Navy/Royal Blue)','54" x 75"',2,612,5,'house'],
                [null,'Pillowcase King (Unpriced)','20" x 30"',4,0,0,'house'],
                [null,'Pillowcase 18x26 (Unpriced)','18" x 26"',6,0,0,'house'],
                [null,'Nursing Pillow Dino (Unpriced)','Standard',2,0,0,'house'],
            ]],
            ['18-1209','2026-12-03','FLORES, RAQUEL','DIGOS','SPX','839',null,null,0,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens King Colored Pillow','20" x 30"',36,612,5,'house'],
            ]],
            ['18-1210','2026-12-03','CLAUD, AMOR LANTICSE','DIGOS','SPX','840',null,'2026-12-17',0,13594.50,null,null,null,'Served',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',30,477,5,'house'],
            ]],
            ['18-1211','2026-12-03','CABATIC, VIRGIE P.','DAVAO','SPX','841',null,'2026-12-17',0,5437.80,null,null,null,'Served',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
            ['18-1212','2026-12-04','Day, Chilly C','CATEEL','SPX',null,null,null,0,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',30,477,5,'house'],
                [null,'King Character Panel (5 boys/5 girls)','20" x 30"',10,359,5,'outside'],
                [null,'King Colored Asstd','20" x 30"',20,352,5,'house'],
                [null,'PBM Full Double Colored','54" x 75"',2,1385,5,'house'],
                [null,'PBM Queen Colored','60" x 75"',2,1491,5,'house'],
            ]],
            ['18-1213','2026-12-04','CLAUD, AMOR LANTICSE','DIGOS','SPX',null,null,null,0,0,null,null,null,'Pending',false,[
                [null,'King Character Panel (10 boys/10 girls)','20" x 30"',20,359,5,'outside'],
                [null,'Jumbo Character Pattern (6 girls/6 boys)','7" x 36"',12,392,5,'outside'],
            ]],
            ['18-1213A','2026-12-01','LICAYAN, PRINCE LLOYD','TAGUM','SPX','798','2026-12-01','2026-12-04',0,5665.80,null,null,null,'JO 798 (Dec 1)',false,[
                [null,'Queen PBM Colored Asstd','60" x 75"',4,1491,5,'house'],
            ]],
            ['18-1213B','2026-12-02','PAREÑO, MA. GRESILDA P.','POLOMOLOK','SPX','799','2026-12-02','2026-12-05',0,2631.50,null,null,null,'JO 799 (Dec 2)',false,[
                [null,'Full Double PBM Colored (Royal Blue)','54" x 75"',2,1385,5,'house'],
            ]],
            ['18-1214','2026-12-07','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX',null,null,'2026-12-10',0,30232.80,null,null,null,'Corrected: Added 6 Featherless White (3204 / 3043.80)',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',60,477,5,'house'],
                ['22535','Featherless White','20" x 30"',6,534,5,'house'],
            ]],
            ['18-1215','2026-12-07','ORIAS, NELIA','MALITA','SPX','916',null,null,0,0,null,null,null,'Corrected: Included 91704 Paper Bag (660 / 627)',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',30,477,5,'house'],
                [null,'Body Pillow Character Panel','16" x 40"',12,474,5,'outside'],
                [null,'Jumbo Pillow Character Panel','7" x 36"',6,421,5,'outside'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',10,66,5,'house'],
            ]],
            ['18-1216','2026-12-09','LIM, JUANA','STA CRUZ','SPX','c/o dkmain',null,'2026-12-18',0,6821.00,null,null,null,'Corrected Net 7,495->6,821',false,[
                [null,'King Character Panel','20" x 30"',20,359,5,'outside'],
            ]],
            ['18-1217','2026-12-10','CLAUD, AMOR LANTICSE','DIGOS','SPX','930',null,null,0,14236.70,null,null,null,'741 unserved balance',false,[
                [null,'King Character Panel (10 boys/10 girls)','20" x 30"',20,359,5,'outside'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',18,477,5,'house'],
            ]],
            ['18-1218','2026-12-10','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX',null,null,'2026-12-10',0,10830.00,null,null,null,'Served',false,[
                ['80960','M - I Love Dakki Paper Bag - Small','Small',50,44,5,'house'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',50,66,5,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',100,59,5,'house'],
            ]],
            ['18-1219','2026-12-11','COMENDADOR, JUDETH C','KIDAPAWAN','SPX',null,null,null,0,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',6,477,5,'house'],
            ]],
            ['18-1220','2026-12-11','Madamba, David B.','MIDSAYAP','SPX','470',null,null,0,0,null,null,null,'Pending',false,[
                [null,'King Pillow Panel (5 boys/10 girls)','20" x 30"',15,359,5,'outside'],
                [null,'King Pillow Pattern (8 boys/7 girls)','20" x 30"',15,320,5,'outside'],
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',30,477,5,'house'],
            ]],
            ['18-1221','2026-12-12','JANITO, ALFREDO JR. P','MIDSAYAP','SPX',null,null,null,1470.00,0,null,null,null,'Pending',false,[
                [null,'13x18 Character Kiddie Pillow','13" x 18"',48,179,5,'outside'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',60,66,5,'house'],
            ]],
            ['18-1222','2026-12-12','LUCENO, RAQUEL C','DIGOS','SPX',null,null,null,904.00,0,null,null,null,'Fixed date typo Sec.12->Dec.12',false,[
                [null,'King Character Pillow Panel','20" x 30"',20,359,5,'outside'],
            ]],
            ['18-1223','2026-12-12','ASUMBRADO, ROSENI S.','DAVAO','SPX','c/o dkmain',null,'2026-12-17',0,4503.00,null,null,null,'Corrected Net 4,713->4,503',false,[
                [null,'Body Pillow Character Panel','16" x 40"',10,474,5,'outside'],
            ]],
            ['18-1224','2026-12-14','FLORA, NELVI ROSE L.','NORTH COTABATO','SPX',null,null,null,0,0,null,null,null,'Pending',false,[
                ['80960','M - I Love Dakki Paper Bag - Small','Small',30,44,5,'house'],
                ['91704','M - I Love Dakki 2-in-1 Paper Bag - Big','2-in-1 Big',40,66,5,'house'],
                ['95385','M - I Love Dakki Paper Bag - Big','Big',30,59,5,'house'],
            ]],
            ['18-1225','2026-12-14','ZAMBRANO, DANIELLE LIZAN H.','KIDAPAWAN','SPX',null,null,null,0,0,null,null,null,'Corrected Jumbo 372.40 & Qty 212; 42 Generic Kiddie unpriced pending confirm',false,[
                [null,'King Panel Generic (Verses & Sports)','20" x 30"',60,327,5,'house'],
                [null,'Body Pillow Colored','18" x 44"',12,549,5,'house'],
                [null,'Jumbo Pillow Colored','8" x 40"',12,538,5,'house'],
                [null,'13x18 Kiddie Character (SB/KT)','13" x 18"',60,179,5,'outside'],
                ['95709','Body Pillow Character Panel (KT/SB)','16" x 40"',4,474,5,'outside'],
                ['95807','Jumbo Character Pattern (KT/SB)','7" x 36"',3,392,5,'outside'],
                ['96116','Jumbo Character Panel (SB Jump)','7" x 36"',1,421,5,'outside'],
                ['95054','King Character Pattern (KT/SB)','20" x 30"',18,320,5,'outside'],
                [null,'13x18 Kiddie Kawaii Doggy #1 (Unconfirmed Price)','13" x 18"',14,0,0,'house'],
                [null,'13x18 Kiddie Kawaii Doggy #2 (Unconfirmed Price)','13" x 18"',16,0,0,'house'],
                [null,'13x18 Kiddie Pomy/Suezy (Unconfirmed Price)','13" x 18"',12,0,0,'house'],
            ]],
            ['18-1226','2026-12-15','COSTE, IMELDA A.','IGACOS','SPX',null,null,null,0,0,null,null,null,'Pending',false,[
                [null,'2-in-1 Teens Colored Pillow','18" x 26"',12,477,5,'house'],
            ]],
        ];

        DB::transaction(function () use ($orders) {
            foreach ($orders as $o) {
                [$poNum, $date, $dealerName, $city, $courier, $jo, $joDate, $shipped, $sf, $served, $bank, $cheque, $due, $remarks, $cancelled, $lines] = $o;

                if (PurchaseOrder::where('po_number', $poNum)->exists()) {
                    continue;
                }

                $dealer = Dealer::firstOrCreate(
                    ['name' => $dealerName],
                    ['city' => $city, 'region' => 'mindanao', 'default_courier' => $courier]
                );

                if (empty($dealer->city) && $city) {
                    $dealer->update(['city' => $city]);
                }

                $po = PurchaseOrder::create([
                    'po_number' => $poNum,
                    'po_control_no' => $city . ' - ' . $poNum,
                    'jo_number' => $jo,
                    'jo_date' => $joDate,
                    'date_shipped' => $shipped,
                    'order_date' => $date,
                    'dealer_id' => $dealer->id,
                    'dealer_name_snapshot' => $dealer->name,
                    'city' => $city,
                    'region' => 'mindanao',
                    'courier' => $courier,
                    'remarks' => $remarks,
                    'bank_name' => $bank,
                    'cheque_no' => $cheque,
                    'due_date' => $due,
                    'shipping_fee' => $sf,
                    'rebate_deduction' => 0,
                    'served_net' => $served,
                    'is_cancelled' => $cancelled,
                ]);

                foreach ($lines as $l) {
                    [$code, $name, $size, $qty, $ws, $disc, $brand] = $l;
                    $product = $code ? Product::where('code', $code)->first() : null;
                    $po->items()->create([
                        'product_id' => $product?->id,
                        'code_snapshot' => $code,
                        'name_snapshot' => $name,
                        'size_snapshot' => $size,
                        'brand_type_snapshot' => $brand,
                        'qty' => $qty,
                        'wholesale_snapshot' => $ws,
                        'discount_snapshot' => $disc,
                        'moq_snapshot' => $product?->moq ?? 1,
                    ]);
                }
            }
        });
    }
}