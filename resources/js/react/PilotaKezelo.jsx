import axios from 'axios';
import { useEffect, useState } from 'react';

const ures = { nev: '', nem: '', szuldat: '', nemzet: '' };

const hibaStilus = { color: '#f56a6a', margin: '0.5em 0 0 0' };

export default function PilotaKezelo({ bejelentkezve }) {
    const [pilotak, setPilotak] = useState([]);
    const [oldal, setOldal] = useState(1);
    const [utolsoOldal, setUtolsoOldal] = useState(1);
    const [osszes, setOsszes] = useState(0);
    const [kereses, setKereses] = useState('');
    const [szuro, setSzuro] = useState('');
    const [urlap, setUrlap] = useState(ures);
    const [szerkesztett, setSzerkesztett] = useState(null);
    const [hibak, setHibak] = useState({});
    const [uzenet, setUzenet] = useState('');
    const [betoltes, setBetoltes] = useState(false);

    function betolt() {
        setBetoltes(true);
        axios
            .get('/api/pilotak', { params: { page: oldal, nev: szuro } })
            .then((valasz) => {
                setPilotak(valasz.data.data);
                setUtolsoOldal(valasz.data.last_page);
                setOsszes(valasz.data.total);
            })
            .catch(() => setUzenet('Az adatok betöltése nem sikerült.'))
            .finally(() => setBetoltes(false));
    }

    useEffect(betolt, [oldal, szuro]);

    function keres(e) {
        e.preventDefault();
        setOldal(1);
        setSzuro(kereses);
    }

    function valtozas(e) {
        setUrlap({ ...urlap, [e.target.name]: e.target.value });
    }

    function szerkeszt(pilota) {
        setSzerkesztett(pilota.az);
        setUrlap({ nev: pilota.nev, nem: pilota.nem, szuldat: pilota.szuldat ?? '', nemzet: pilota.nemzet });
        setHibak({});
        setUzenet('');
        document.getElementById('pilota-urlap').scrollIntoView({ behavior: 'smooth' });
    }

    function megse() {
        setSzerkesztett(null);
        setUrlap(ures);
        setHibak({});
    }

    function ment(e) {
        e.preventDefault();
        const adatok = { ...urlap, szuldat: urlap.szuldat === '' ? null : urlap.szuldat };
        const kerelem = szerkesztett ? axios.put(`/api/pilotak/${szerkesztett}`, adatok) : axios.post('/api/pilotak', adatok);
        kerelem
            .then(() => {
                setUzenet(szerkesztett ? 'A pilóta adatainak módosítása sikerült.' : 'Az új pilóta mentése sikerült.');
                megse();
                betolt();
            })
            .catch((hiba) => {
                if (hiba.response && hiba.response.status === 422) {
                    setHibak(hiba.response.data.errors);
                } else {
                    setUzenet('A mentés nem sikerült.');
                }
            });
    }

    function torol(pilota) {
        if (!confirm(`Biztosan törli ${pilota.nev} adatait? Az eredményei is törlődnek.`)) {
            return;
        }
        axios
            .delete(`/api/pilotak/${pilota.az}`)
            .then(() => {
                setUzenet('A pilóta törlése sikerült.');
                if (szerkesztett === pilota.az) {
                    megse();
                }
                betolt();
            })
            .catch(() => setUzenet('A törlés nem sikerült.'));
    }

    return (
        <>
            {uzenet && (
                <div className="box">
                    <p>{uzenet}</p>
                </div>
            )}

            {bejelentkezve ? (
                <form id="pilota-urlap" onSubmit={ment}>
                    <h3>{szerkesztett ? 'Pilóta módosítása' : 'Új pilóta'}</h3>
                    <div className="row gtr-uniform">
                        <div className="col-6 col-12-xsmall">
                            <label htmlFor="nev">Név</label>
                            <input type="text" name="nev" id="nev" value={urlap.nev} onChange={valtozas} maxLength="50" />
                            {hibak.nev && <p style={hibaStilus}>{hibak.nev[0]}</p>}
                        </div>
                        <div className="col-6 col-12-xsmall">
                            <label htmlFor="nem">Nem</label>
                            <select name="nem" id="nem" value={urlap.nem} onChange={valtozas}>
                                <option value="">Válasszon</option>
                                <option value="F">férfi</option>
                                <option value="N">nő</option>
                            </select>
                            {hibak.nem && <p style={hibaStilus}>{hibak.nem[0]}</p>}
                        </div>
                        <div className="col-6 col-12-xsmall">
                            <label htmlFor="szuldat">Születési dátum</label>
                            <input type="text" name="szuldat" id="szuldat" value={urlap.szuldat} onChange={valtozas} placeholder="éééé-hh-nn" />
                            {hibak.szuldat && <p style={hibaStilus}>{hibak.szuldat[0]}</p>}
                        </div>
                        <div className="col-6 col-12-xsmall">
                            <label htmlFor="nemzet">Nemzetiség</label>
                            <input type="text" name="nemzet" id="nemzet" value={urlap.nemzet} onChange={valtozas} maxLength="30" placeholder="pl. magyar" />
                            {hibak.nemzet && <p style={hibaStilus}>{hibak.nemzet[0]}</p>}
                        </div>
                    </div>
                    <ul className="actions" style={{ marginTop: '2em' }}>
                        <li>
                            <input type="submit" value="Mentés" className="primary" />
                        </li>
                        {szerkesztett && (
                            <li>
                                <button type="button" className="button" onClick={megse}>
                                    Mégse
                                </button>
                            </li>
                        )}
                    </ul>
                </form>
            ) : (
                <div className="box">
                    <p>
                        A lista mindenki számára elérhető. Új pilóta felvételéhez, módosításhoz és törléshez <a href="/login">jelentkezzen be</a>.
                    </p>
                </div>
            )}

            <h3>Pilóták</h3>
            <form onSubmit={keres}>
                <div className="row gtr-uniform">
                    <div className="col-6 col-12-small">
                        <input type="text" value={kereses} onChange={(e) => setKereses(e.target.value)} placeholder="Keresés név szerint" />
                    </div>
                    <div className="col-6 col-12-small">
                        <input type="submit" value="Keresés" />
                    </div>
                </div>
            </form>
            <p>{betoltes ? 'Betöltés...' : `Találatok száma: ${osszes}`}</p>
            <div className="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Azonosító</th>
                            <th>Név</th>
                            <th>Nem</th>
                            <th>Születési dátum</th>
                            <th>Nemzetiség</th>
                            {bejelentkezve && <th>Műveletek</th>}
                        </tr>
                    </thead>
                    <tbody>
                        {pilotak.map((pilota) => (
                            <tr key={pilota.az}>
                                <td>{pilota.az}</td>
                                <td>{pilota.nev}</td>
                                <td>{pilota.nem === 'N' ? 'nő' : 'férfi'}</td>
                                <td>{pilota.szuldat ? pilota.szuldat.replaceAll('-', '.') : 'ismeretlen'}</td>
                                <td>{pilota.nemzet}</td>
                                {bejelentkezve && (
                                    <td>
                                        <ul className="actions small" style={{ margin: 0 }}>
                                            <li>
                                                <button type="button" className="button small" onClick={() => szerkeszt(pilota)}>
                                                    Módosítás
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" className="button small" onClick={() => torol(pilota)}>
                                                    Törlés
                                                </button>
                                            </li>
                                        </ul>
                                    </td>
                                )}
                            </tr>
                        ))}
                        {!betoltes && pilotak.length === 0 && (
                            <tr>
                                <td colSpan={bejelentkezve ? 6 : 5}>Nincs a keresésnek megfelelő pilóta.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
            <ul className="pagination">
                <li>
                    <button type="button" className="button" disabled={oldal === 1} onClick={() => setOldal(oldal - 1)}>
                        Előző
                    </button>
                </li>
                <li>
                    <span className="page active">
                        {oldal} / {utolsoOldal}
                    </span>
                </li>
                <li>
                    <button type="button" className="button" disabled={oldal >= utolsoOldal} onClick={() => setOldal(oldal + 1)}>
                        Következő
                    </button>
                </li>
            </ul>
        </>
    );
}
