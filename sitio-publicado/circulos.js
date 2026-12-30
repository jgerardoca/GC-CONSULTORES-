/* Círculos animados de fondo, como los de la portada, en el resto de la página. */
(function () {
    const estilo = document.createElement('style');
    estilo.textContent = `
.con-circulos{isolation:isolate}
section.con-circulos,.diff-inner.con-circulos{position:relative}
.circulos{position:absolute;top:0;bottom:0;left:0;right:0;overflow:hidden;pointer-events:none;z-index:-1}
div.container.con-circulos{position:relative}
div.container>.circulos{left:calc(50% - 50vw);right:calc(50% - 50vw)}
.circulo{position:absolute;width:var(--t);height:var(--t);margin:calc(var(--t) / -2) 0 0 calc(var(--t) / -2)}
.circulo i{position:absolute;border-radius:50%;border:1px solid rgba(201,168,76,.22);animation:flotar 11s ease-in-out infinite alternate}
.circulo i:nth-child(1){inset:0}
.circulo i:nth-child(2){inset:9%;border-color:rgba(201,168,76,.15);animation-duration:8s;animation-delay:-3s}
.circulo i:nth-child(3){inset:20%;border-color:rgba(201,168,76,.28);animation-duration:14s;animation-delay:-6s}
.circulo b{position:absolute;inset:0;animation:girar 36s linear infinite}
.circulo b::before,.circulo b::after{content:'';position:absolute;width:8px;height:8px;border-radius:50%;background:#c9a84c;opacity:.75}
.circulo b::before{top:-4px;left:calc(50% - 4px)}
.circulo b::after{bottom:14%;right:14%;width:5px;height:5px}
.circulo.inverso b{animation-direction:reverse;animation-duration:48s}
@keyframes girar{to{transform:rotate(360deg)}}
@keyframes flotar{from{transform:translate(-4%,-3%) scale(.96)}to{transform:translate(4%,3%) scale(1.05)}}
@media (max-width:700px){.circulo{opacity:.6;zoom:.6}}
@media (prefers-reduced-motion:reduce){.circulo i,.circulo b{animation:none}}`;
    document.head.append(estilo);

    function circulo(x, y, tam, inverso) {
        const c = document.createElement('span');
        c.className = 'circulo' + (inverso ? ' inverso' : '');
        c.style.cssText = 'left:' + x + ';top:' + y + ';--t:' + tam + 'px';
        c.innerHTML = '<i></i><i></i><i></i><b></b>';
        return c;
    }
    document.querySelectorAll('section:not(.hero), body > .container, footer').forEach((bloque, n) => {
        // si la sección pinta su fondo en un contenedor interior, los círculos van dentro de él
        bloque = bloque.querySelector(':scope > .diff-inner') || bloque;
        const capa = document.createElement('div');
        capa.className = 'circulos';
        capa.setAttribute('aria-hidden', 'true');
        const derecha = n % 2 === 0;
        capa.append(circulo(derecha ? '92%' : '8%', '30%', 440, !derecha));
        if (bloque.offsetHeight > 500) capa.append(circulo(derecha ? '6%' : '94%', '80%', 300, derecha));
        bloque.classList.add('con-circulos');
        bloque.prepend(capa);
    });
})();
