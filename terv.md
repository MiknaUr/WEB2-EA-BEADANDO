# Web programozás II előadás beadandó terv (Laravel)

## Közös szabályok
- Repo: git@github.com:MiknaUr/WEB2-EA-BEADANDO.git (SSH), nyilvános
- Mindenki saját, azonosítható git névvel és email címmel commitol, commit signing nem szükséges
- Személyenként legalább 5 commit, minden feladat külön
- A .env fájl és a temp mappa soha nem kerül fel (!)
- A vendor és node_modules mappák a Laravel alap .gitignore szerint nem kerülnek fel
- Helyi futtatás a temp mappában lévő Portable PHP 8.4 csomaggal
- Dev1 a master branchen dolgozik, Dev2 saját branchen, ami a terv szerint lesz majd mergelve
- Közös fájlokat (routes/web.php, bootstrap/app.php, layout, menü, UserSeeder.php) csak Dev1 módosít, a DatabaseSeeder.php fájlt csak Dev2, a conflictok elkerülése érdekében

## Előkészítés (Dev1, master branch)
- Commit 1: .gitignore kiegészítése (.env, temp), a Portable-Laravel-12.25-with Auth bemásolása, rá a 07-08-Authentication megoldás fájljai a Megoldasok mappából
- Commit 2: Helyi MySQL adatbázis beállítása, .env.example frissítése, migrációk és UserSeeder futtatása
- Commit 3: Admin middleware a role mező alapján (1: admin, 2: regisztrált), regisztrálása a bootstrap/app.php fájlban, üres routes/data.php bekötése a web.php fájlba Dev2 számára
- Commit 4: Ingyenes reszponzív téma, közös Blade komponens layout a Dynamic layout design (Layouts Using Components) szerint, menü váz minden menüponttal és szerepkör szerinti láthatósággal, lábléc a készítők nevével és Neptun kódjával, a Főoldal képeinek feltöltése
- Dev2 felvétele közreműködőnek (Settings, Collaborators)
- Dev2 klónozza a repót és létrehozza a dev2 branchet a master branchből

## Dev1 fele (master branch)
- Commit 5: Bejelentkezés és regisztráció oldalak magyarítása és témához igazítása, admin felhasználó a UserSeeder osztályban
- Commit 6: Kapcsolat menü, űrlap, Message modell és migráció, mentés adatbázisba
- Commit 7: Szerver oldali validáció a kapcsolat űrlaphoz, hibaüzenetek visszaírása
- Commit 8: Üzenetek menü táblázattal, fordított időrend, küldési idő kiírása, auth middleware védelemmel
- Commit 9: Teszt menü, űrlapos alkalmazás a 4 műveletes kalkulátor nehézségével (minta: 09 Program tesztelése)
- Commit 10: Unit és Feature tesztek a Teszt menühöz, hasonló mennyiségben, mint a mintában (8 Unit, 4 Feature)

## Dev2 fele (dev2 branch)
- Minden útvonal a routes/data.php fájlba kerül, saját modellekkel, kontrollerekkel és nézetekkel
- Commit 1: Adatbázis kiválasztása a megadott forrásokból, migrációk a 3 táblához (minta: 04c Migration és Seeder)
- Commit 2: Eloquent modellek és seederek a 3 táblához, DatabaseSeeder bővítése
- Commit 3: Főoldal látványos bemutató tartalommal, a public/images mappa képeivel és az internetről gyűjtött szövegekkel
- Commit 4: Adatbázis menü, adatok megjelenítése mind a 3 táblából
- Commit 5: Diagram menü Chart.js használatával, adatok az adatbázisból
- Commit 6: CRUD menü egy táblához, listázás és létrehozás (minta: 05-06 CRUD alkalmazás)
- Commit 7: CRUD szerkesztés és törlés, admin middleware védelemmel
- Commit 8: JSON végpontok egy táblához (Create, Read, Update, Delete) a React menü számára
- Commit 9: React menü, React kliens Axios használatával, Vite builddel (nem Babel/standalone)

## Pr
- Dev2 pull requestet nyit a dev2 branchből a masterbe
- Dev1 átnézi, feloldja az ütközéseket, majd mergeli
- A dev2 branch megmarad a merge után

## Utómunka
- Dev1: Nethely regisztráció, ingyenes tárhely, domain és webcím (PHP 8)
- Dev1: FTP hozzáférés (FTP/SFTP) és MySQL adatbázis létrehozása a Nethely felületén
- Dev1: Feltöltés FTP-vel a gyakorlati PDF Laravel tárhely fejezete szerint, .env a tárhely adataival
- Dev1: Migráció és seeding a tárhely adatbázisán, admin felhasználó létrehozása
- Dev2: Tesztelés a nhely.hu címen minden szerepkörrel
- Mindketten: Hibajavítások külön commitokban, utána újrafeltöltés FTP-vel

## Dokumentáció TODO
- Legalább 10 oldal képernyőképekkel
- Választott téma neve és forrása
- Minden pont megvalósításának leírása, ki melyik részt készítette
- Weboldal URL, GitHub URL
- FTP, adatbázis és admin belépési adatok
- Képernyőképek a tesztek futtatásáról
- Fájlnév: Név-NeptunKód.pdf, mindkét fejlesztő külön beadja Teamsen
