<?php include("header.php") ?>
<div class="home">
    <section class="home1">
        <article class="recapiti1">
            <h2>Effettua il tuo Ordine</h2>
            <form id="form-ordine">
                <div class="prodotto-ordine" data-prezzo="15.00">
                    <div class="info">
                        <span class="nome-prodotto">Arrosto Della Tradizione</span>
                        <span class="prezzo">15,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="18.00">
                    <div class="info">
                        <span class="nome-prodotto">Costata Alla Brace</span>
                        <span class="prezzo">18,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="22.00">
                    <div class="info">
                        <span class="nome-prodotto">Grigliata Mista Della Casa</span>
                        <span class="prezzo">22,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="12.00">
                    <div class="info">
                        <span class="nome-prodotto">Salsiccia della Casa</span>
                        <span class="prezzo">12,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="14.00">
                    <div class="info">
                        <span class="nome-prodotto">Involtini Siciliani</span>
                        <span class="prezzo">14,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="20.00">
                    <div class="info">
                        <span class="nome-prodotto">Tagliata di Scottona</span>
                        <span class="prezzo">20,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="2.00">
                    <div class="info">
                        <span class="nome-prodotto">Acqua Minerale (1L)</span>
                        <span class="prezzo">2,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="3.00">
                    <div class="info">
                        <span class="nome-prodotto">Coca Cola (Lattina)</span>
                        <span class="prezzo">3,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="prodotto-ordine" data-prezzo="8.00">
                    <div class="info">
                        <span class="nome-prodotto">Vino della Casa (0.75L)</span>
                        <span class="prezzo">8,00 €</span>
                    </div>
                    <div class="pulsanti">
                        <button type="button" class="btn-meno">-</button>
                        <span class="quantita">0</span>
                        <button type="button" class="btn-piu">+</button>
                    </div>
                </div>

                <div class="totale">
                    Totale Ordine: <span id="totale-ordine">0.00 €</span>
                </div>

                <div class="box-invia">
                    <button type="submit" class="btn-invia">Conferma Ordine</button>
                </div>
            </form>
        </article>
    </section>
    <?php include("aside.php") ?>
</div>
<?php include("footer.php") ?>