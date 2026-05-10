/*
localhostbrowser path
http://localhost/wp-content/plugins/biztechs-shortcode-plugin/assets/css/style.css?ver=1.0.0*/

removebar= document.getElementById("removebar");

function handleClick() {
fixedfooterbar= document.getElementById("fixedfooterbar");
fixedfooterbar.classList.add("hide");
}



removebar.addEventListener('click', handleClick);

