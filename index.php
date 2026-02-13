<?php
include 'header.php';
?>

<section style="max-width:900px; margin:20px auto; line-height:1.6;">

    <h2>Catbeats – Revista Online de Muzica</h2>

    <p>
        Catbeats este un site dezvoltat in PHP si MySQL, unde pot fi publicate si gestionate articole despre muzica. Vizitele sunt salvate automat in baza de date, iar utilizatorii pot vedea statistici utile intr-o sectiune 		dedicata.
    </p>
	<h3>Interactiune utilizatori–sistem</h3>
     <img src="permisiuni_useri.png" alt="Interactiune utilizatori–sistem" style="max-width:100%;">
     <p>Vizitatorii pot naviga pe site si pot citi articolele publicate. Isi pot crea un cont si se pot autentifica pentru a accesa mai multe functionalitati. 
     Utilizatorii pot consulta pagina de statistici pentru a vedea informatii despre activitatea websiteului.
     Editorii au posibilitatea de a adauga sau sterge articole. 
     Administratorii pot gestiona rolurile utilizatorilor.</p>
  
	<h3>Structura bazei de date</h3>
    	<p><b>Tabele si Coloane:</b></p>
    	<p><b>users</b>: id, username, email, password, role_id, created_at</p>

        <p><b>roles</b>: id, name</p>

        <p><b>articles</b>: id, title, image, content, category_id, author_id, created_at</p>

        <p><b>categories</b>: id, name</p>

        <p><b>visits</b>: id, ip_address, page, visited_at</p>

    <h4>Relatii intre tabele</h4>
    <div align="center">
            <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Din</th>
             
                <th>Catre</th>
                <th>Relatie</th>
            </tr>

            <tr>
                <td>users.role_id</td>
                
                <td>roles.id</td>
                <td>Un user are un rol</td>
            </tr>

            <tr>
                <td>articles.category_id</td>
               
                <td>categories.id</td>
                <td>Un articol apartine unei categorii</td>
            </tr>

            <tr>
                <td>articles.author_id</td>
                
                <td>users.id</td>
                <td>Un articol are un autor</td>
            </tr>
        </table>
	</div>
	
    <h3>Parsare continut din surse externe</h3>
    <p>
        Pagina <b>Scena Indie</b> preia automat continut dintr-un RSS extern folosind
        simplexml_load_file().
    </p>
	<h3>Securitate</h3>
    <p>Aplicatia are un sistem de autentificare cu sesiuni PHP, iar parolele sunt criptate folosind password_hash() pentru a fi stocate in siguranta. Pentru accesul la baza de date folosesc PDO si prepared statements, ceea ce protejeaza aplicatia impotriva SQL Injection. In plus, datele afisate sunt trecute prin htmlspecialchars() pentru a preveni atacurile XSS.</p>

    

   

 

</section>

<?php include 'footer.php'; ?>
