# Lab · Creatividad Informática

Experimentos que hacemos por curiosidad: ideas que no caben en un proyecto de cliente, pero que nos enseñan algo nuevo.

Sitio: **https://lab.creatividadinformatica.cl**

![Acuario de vida: 2001 en Prolog vs 2026](public/acuario/img/antes-y-ahora.jpg)

## Experimento 01 · Acuario de vida

Un ecosistema de vida artificial que vive y evoluciona solo.

**La historia.** A comienzos de los 2000, como proyecto universitario, programé en Prolog un acuario: un pez era un píxel, los más grandes eran 2 y 4 píxeles; nacían de huevos, comían plancton o se comían entre ellos. Era inteligencia artificial clásica: reglas lógicas que cada criatura seguía. La historia completa está en [lab.creatividadinformatica.cl](https://lab.creatividadinformatica.cl/#historia).

25 años después lo reconstruimos conversando con Claude, una IA generativa, fase por fase.

**Qué tiene hoy**

- **Ecosistema**: plancton, sardinas en cardumen, jureles que cazan en grupo, tiburones azulejo, cangrejos ermitaños y piqueros que pescan en picada.
- **Evolución**: cada cría hereda genes (velocidad, tamaño, visión, color y, en los cangrejos, tolerancia al aire) con mutaciones. Los linajes que se alejan forman especies nuevas con nombre propio, y un árbol evolutivo muestra quién desciende de quién.
- **El islote**: los cocos llegan flotando y germinan, llegan los piqueros y las semillas de frutales, y los cangrejos pueden conquistar la tierra hasta convertirse en cangrejos de los cocoteros.
- **El cielo**: día y noche, clima variable, arcoíris, y una luna con fases reales de 29,5 días.
- **Visitantes**: delfines, ballena jorobada, tortuga verde y un bote de pesca con un buzo.
- **Acontecimientos raros**: frenesí alimenticio, mar bioluminiscente, lluvia de estrellas, eclipse de sol, volcán submarino y marea roja.
- **Protagonista del día**, con cámara que lo sigue y su historia de vida.
- **Máquina del tiempo** para volver a cualquier día y reproducir la historia.
- **Álbum de descubrimientos**, hitos en los días 100, 365 y… 1000.
- **Sonidos** sintetizados en el navegador, sin archivos de audio.
- El mundo se guarda en el navegador y sigue vivo mientras no estás.

**Tecnología.** Una sola página HTML con JavaScript y Canvas 2D, sin dependencias ni compilación. Simulación determinista con semilla: `/acuario/?semilla=12345` inicia un mundo con ese comienzo, y `/acuario/?vista` muestra un mundo de demostración sin interfaz (lo usa la landing). Atajos: `#bote` y `#ovni`.

## Estructura

```
public/            raíz del sitio (document root)
  index.html       landing del Lab
  assets/          imágenes de la landing
  acuario/         experimento 01
deploy.sh          publicación en el servidor (git pull + copia de public/)
```

Para agregar un experimento nuevo: crear `public/<nombre>/index.html` y una tarjeta en `public/index.html`.

## Publicación

El servidor (HestiaCP) tiene una copia del repositorio en `~/apps/lab` y un cron que cada minuto corre:

```bash
bash ~/apps/lab/deploy.sh ~/web/lab.creatividadinformatica.cl/public_html
```

Si hay cambios en `main`, los trae y copia `public/` al sitio: todo lo que se sube a `main` queda publicado solo.

## Licencia

MIT. Ver [LICENSE](LICENSE).
