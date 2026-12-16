<?php require "header.php"; ?>

<main>
    <section>
        <h2>Nous contacter</h2>

        <div class="livres">

            <form action="merci.php" method="GET">

                <fieldset>
                    <legend>Vos informations</legend>
                      <label for="nom">Nom ou pseudo</label>
                    <input type="text" id="nom" name="nom" required>

                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email">
                </fieldset>
                <fieldset>
                    <legend>Votre proposition de livre</legend>

                    <label for="genre">Genre</label>
                    <select id="genre" name="genre">
                        <option value="fantasy">Fantasy</option>
                        <option value="science-fiction">Science-fiction</option>
                        <option value="horreur">Horreur et gothique</option>
                    </select>

                    <label for="message">Votre message</label>
                    <textarea id="message" name="message" rows="6"></textarea>

                    <button type="submit">Envoyer</button>
                </fieldset>
            </form>
        </div>
    </section>
</main>
<?php require "footer.php"; ?>