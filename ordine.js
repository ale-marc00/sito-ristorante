document.addEventListener("DOMContentLoaded", function () {
    const prodotti = document.querySelectorAll(".prodotto-ordine");
    const totaleOrdine = document.getElementById("totale-ordine");
    const aside = document.querySelector("aside");
    const form = document.getElementById("form-ordine");

    if (!form) return;

    function svuotaAside() {
        if (aside) {
            aside.innerHTML = `
                <div class="carrello">
                    <h2>Il tuo Ordine</h2>
                    <p class="vuoto">Il carrello è vuoto.</p>
                </div>
            `;
        }
    }

    function aggiornaTotaleForm() {
        let totale = 0;
        prodotti.forEach((prodotto) => {
            const prezzo = parseFloat(prodotto.getAttribute("data-prezzo"));
            const quantita = parseInt(prodotto.querySelector(".quantita").textContent) || 0;
            totale += prezzo * quantita;
        });
        if (totaleOrdine) {
            totaleOrdine.textContent = totale.toFixed(2) + " €";
        }
    }

    function mostraRiepilogoAside() {
        let totale = 0;
        let haProdotti = false;
        let riepilogoHTML = `
            <div class="carrello">
                <h2>Il tuo Ordine</h2>
                <ul class="lista-carrello">
        `;

        prodotti.forEach((prodotto) => {
            const nome = prodotto.querySelector(".nome-prodotto").textContent;
            const prezzo = parseFloat(prodotto.getAttribute("data-prezzo"));
            const quantita = parseInt(prodotto.querySelector(".quantita").textContent) || 0;

            if (quantita > 0) {
                haProdotti = true;
                const subtotale = prezzo * quantita;
                totale += subtotale;
                riepilogoHTML += `
                    <li>
                        <span class="nome">${nome}</span>
                        <span class="dettaglio">${quantita} x ${prezzo.toFixed(2)} €</span>
                    </li>
                `;
            }
        });

        riepilogoHTML += `
                </ul>
                <div class="totale-lato">
                    <strong>Totale: ${totale.toFixed(2)} €</strong>
                </div>
                <div class="box-azzera">
                    <button type="button" class="btn-azzera">Azzera ordine</button>
                </div>
            </div>
        `;

        if (aside) {
            if (haProdotti) {
                aside.innerHTML = riepilogoHTML;

                const btnAzzera = aside.querySelector(".btn-azzera");
                if (btnAzzera) {
                    btnAzzera.addEventListener("click", function () {
                        prodotti.forEach((prodotto) => {
                            const quantitaSpan = prodotto.querySelector(".quantita");
                            if (quantitaSpan) {
                                quantitaSpan.textContent = "0";
                            }
                        });
                        aggiornaTotaleForm();
                        svuotaAside();
                    });
                }
            } else {
                svuotaAside();
            }
        }
    }

    prodotti.forEach((prodotto) => {
        const btnMeno = prodotto.querySelector(".btn-meno");
        const btnPiu = prodotto.querySelector(".btn-piu");
        const quantitaSpan = prodotto.querySelector(".quantita");

        if (btnMeno && btnPiu && quantitaSpan) {
            btnMeno.addEventListener("click", function () {
                let qta = parseInt(quantitaSpan.textContent) || 0;
                if (qta > 0) {
                    qta--;
                    quantitaSpan.textContent = qta;
                    aggiornaTotaleForm();
                }
            });

            btnPiu.addEventListener("click", function () {
                let qta = parseInt(quantitaSpan.textContent) || 0;
                qta++;
                quantitaSpan.textContent = qta;
                aggiornaTotaleForm();
            });
        }
    });

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        mostraRiepilogoAside();
    });

    svuotaAside();
    aggiornaTotaleForm();
});
