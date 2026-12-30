/* Lista de inmuebles. Para publicar uno, copie el bloque de ejemplo dentro
   de los corchetes (sin los signos de comentario) y complete sus datos.
   operacion: "Venta" o "Renta". fotos, ubicacion, mapa y enlace son opcionales.
   La primera foto es la principal.

   {
     operacion: "Venta",
     titulo: "",
     precio: "",
     ubicacion: "",
     descripcion: "",
     fotos: [ { src: "fotos/nombre-de-la-foto.jpg", nota: "Fachada" } ],
     enlace: ""
   },
*/
const INMUEBLES = [
    {
        operacion: "Venta",
        titulo: "Edificio de dos niveles",
        precio: "$3,500,000.00 MXN",
        mapa: "https://www.google.com/maps/search/?api=1&query=19.864739,-98.920695",
        ubicacion: "Colonia El Nuevo Cid, Tizayuca, Hidalgo",
        descripcion: "Fachada con portón de acceso y cortina metálica. En el interior, pasillo de acceso y escalera al nivel superior.",
        fotos: [
            { src: "fotos/edificio-fachada-lateral.webp", nota: "Fachada" },
            { src: "fotos/edificio-fachada-frente.webp", nota: "Fachada, vista de frente" },
            { src: "fotos/edificio-acceso.webp", nota: "Pasillo de acceso" },
            { src: "fotos/edificio-escalera.webp", nota: "Escalera" },
            { src: "fotos/edificio-pasillo.webp", nota: "Pasillo interior" },
            { src: "fotos/edificio-propuesta-remodelacion.webp", nota: "Imagen ilustrativa de una posible remodelación. No representa el estado actual del inmueble ni está incluida en la oferta." }
        ],
        enlace: "https://inmueble.mercadolibre.com.mx/MLM-4051318047-edificio-_JM"
    }
];
