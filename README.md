# Lab · Creatividad Informática

Mi espacio para experimentos y proyectos: ideas que no caben en un proyecto de cliente, pero que me enseñan algo nuevo.

Sitio: **https://lab.creatividadinformatica.cl**

![Acuario de vida: antes y ahora](public/acuario/img/antes-y-ahora.jpg)

## 01 · Acuario de vida

Un ecosistema de vida artificial que vive y evoluciona solo.

A comienzos de los 2000, en la universidad, programé en Prolog un acuario: cada pez era un píxel, los más grandes eran 2 y 4 píxeles; nacían de huevos, comían plancton o se comían entre ellos. Era inteligencia artificial clásica: reglas lógicas que escribí a mano, una por una.

En 2026 lo reconstruí conversando con Claude, una IA generativa, fase por fase.

**Qué tiene hoy**

- **Ecosistema**: plancton, sardinas en cardumen, jureles que cazan en grupo, tiburones azulejo, cangrejos ermitaños y piqueros que pescan en picada.
- **Evolución**: cada cría hereda genes (velocidad, tamaño, visión, color y, en los cangrejos, tolerancia al aire) con mutaciones. Los linajes que se alejan forman especies nuevas con nombre propio.
- **El islote**: los cocos llegan flotando y germinan, llegan los piqueros y los frutales, y los cangrejos pueden conquistar la tierra.
- **El cielo**: día y noche, clima variable, arcoíris y una luna con fases reales.
- **Visitantes**: delfines, ballena jorobada, tortuga verde y un bote de pesca con un buzo.
- **Acontecimientos raros**: frenesí alimenticio, mar bioluminiscente, lluvia de estrellas, eclipse, volcán submarino y marea roja.
- **Protagonista del día**, con una cámara que lo sigue.
- **Máquina del tiempo** para volver a cualquier día y reproducir la historia.
- **Álbum de descubrimientos** e hitos en los días 100, 365 y 1000.
- **Sonidos** sintetizados en el navegador, sin archivos de audio.
- El mundo se guarda en el navegador y sigue vivo mientras no estás.

**Tecnología.** Una sola página HTML con JavaScript y Canvas 2D, sin dependencias ni compilación. Cada mundo nace de una semilla: `/acuario/?semilla=12345` inicia un mundo con ese comienzo.

## Estructura

```
public/            raíz del sitio
  index.html       portada del Lab
  assets/          marca e imágenes de la portada
  acuario/         proyecto 01
```

Para agregar un proyecto: una carpeta nueva en `public/` y su bloque en `public/index.html`.

## Licencia

MIT. Ver [LICENSE](LICENSE).
