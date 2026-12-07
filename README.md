# Lab · Creatividad Informática

Mi espacio para experimentos y proyectos: ideas que no caben en un proyecto de cliente, pero que me enseñan algo nuevo.

Sitio: **https://lab.creatividadinformatica.cl**

![Aquarius: antes y ahora](public/aquarius/img/antes-y-ahora.jpg)

## 01 · Aquarius

*Un mar que evoluciona solo.*

Hace 25 años programé en Prolog un acuario donde cada pez era un píxel que seguía reglas. Hoy ese mismo mundo evoluciona y aprende: cada pez tiene un pequeño cerebro de neuronas que hereda de su madre con mutaciones. Los que deciden mejor cuándo huir, comer o cazar sobreviven, y generación tras generación la especie aprende. Además, cada uno gana experiencia y recuerda dónde comió y dónde lo atacaron. Con los días nacen especies que nadie diseñó.

La versión original era inteligencia artificial clásica: reglas lógicas que escribí a mano, una por una. En 2026 la reconstruí conversando con una IA generativa, fase por fase.

**Qué tiene hoy**

- **Ecosistema**: plancton, sardinas en cardumen, jureles que cazan en grupo, tiburones azulejo, cangrejos ermitaños y piqueros que pescan en picada.
- **Aprendizaje**: cada pez tiene un pequeño cerebro de neuronas que hereda con mutaciones (neuroevolución); los que deciden mejor cuándo huir, comer o cazar sobreviven. Además gana experiencia y recuerda dónde comió y dónde lo atacaron.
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

**Tecnología.** Una sola página HTML con JavaScript y Canvas 2D, sin dependencias ni compilación. Cada mundo nace de una semilla: `/aquarius/?semilla=12345` inicia un mundo con ese comienzo.

## 02 · Antópolis

*Una ciudad que se organiza sola.*

![Antópolis](public/antopolis/og.jpg)

Ninguna hormiga sabe dónde está la comida ni cuál es el mejor camino, pero la colonia sí lo descubre. Cada una deja un rastro al volver, los caminos útiles se refuerzan y el orden aparece solo: túneles, guerras, alianzas con pulgones y reinas que heredan rasgos a sus hijas. Y aprenden: las veteranas trabajan y pelean mejor, recuerdan dónde hay comida y dónde las atacaron, y cada colonia hereda un pequeño cerebro de neuronas que evoluciona con cada reina.

La construí conversando con una IA generativa, fase por fase.

**Qué tiene**

- **Hormigas**: dos colonias, negras y rojas, con reina, obreras y soldados. Cavan túneles de verdad, recolectan siguiendo rastros de feromonas, reclutan compañeras cuando encuentran algo dulce y se atacan en columnas.
- **Abejas**: polinizan las flores (solo las flores polinizadas dan semillas y brotes), bailan para avisar dónde hay néctar, enjambran y forman una bola de calor contra las avispas.
- **Avispas, arañas, pulgones, mariquitas y lombrices**: cazadoras, tejedoras, ganado de las hormigas y la vida bajo tierra.
- **Aprendizaje**: las hormigas ganan experiencia, recuerdan dónde hay comida y dónde las atacaron; las abejas memorizan su flor favorita y las avispas aprenden a evitar a los soldados. Cada colonia hereda un pequeño cerebro de neuronas que evoluciona con cada reina.
- **Estaciones y clima**: lluvia que borra los rastros, tormentas que inundan túneles, olas de calor, nieve e invierno.
- **Evolución**: cada reina hereda los genes de su madre con mutaciones (tamaño, mandíbulas, color, agresividad) y nacen linajes con nombre propio.
- **Para jugar**: azúcar, miel, regar, sembrar y ramitas de puente sobre los charcos; seguir a cualquier criatura con su diario; protagonista del día, rarezas, hitos, sonido y máquina del tiempo.
- El mundo se guarda en el navegador y sigue vivo mientras no estás.

`/antopolis/?semilla=12345` inicia una pradera con ese comienzo.

## Estructura

```
public/            raíz del sitio
  index.html       portada del Lab
  assets/          marca e imágenes de la portada
  aquarius/        proyecto 01
  antopolis/       proyecto 02
```

Para agregar un proyecto: una carpeta nueva en `public/` y su bloque en `public/index.html`.

## Licencia

MIT. Ver [LICENSE](LICENSE).
