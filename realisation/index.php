<?php
// ---------- Les produits ----------
$products = [
    [
        "id" => 1,
        "name" => "Blush Day",
        "price" => 450,
        "category" => "Everyday",
        "new" => true,
        "image" => "images/blush-day.jpg",
        "colors" => ["#E8A5AE", "#C96F7F", "#2B2326", "#E6D3B8"],
        "description" => "Abaya fluide avec manches évasées et finitions délicates. Parfaite pour un look doux et élégant au quotidien."
    ],
    [
        "id" => 2,
        "name" => "Lina Flow",
        "price" => 480,
        "category" => "Everyday",
        "new" => false,
        "image" => "images/lina-flow.jpg",
        "colors" => ["#A58A6C", "#6B5A4C"],
        "description" => "Coupe ample et légère, boutons devant. Un basique confortable pour toutes les occasions."
    ],
    [
        "id" => 3,
        "name" => "Soft Noir",
        "price" => 450,
        "category" => "Special",
        "new" => false,
        "image" => "images/soft-noir.jpg",
        "colors" => ["#D8B89A", "#E6CBB0"],
        "description" => "Un noir doux et profond, pensé pour les sorties et les moments spéciaux."
    ],
    [
        "id" => 4,
        "name" => "Rose Mood",
        "price" => 470,
        "category" => "Everyday",
        "new" => true,
        "image" => "images/rose-mood.jpg",
        "colors" => ["#C96F7F", "#E8A5AE"],
        "description" => "Un rose poudré qui se porte facilement, avec une belle matière qui tombe bien."
    ],
    [
        "id" => 5,
        "name" => "Cloud Beige",
        "price" => 440,
        "category" => "Everyday",
        "new" => false,
        "image" => "images/cloud-beige.jpg",
        "colors" => ["#B5766E", "#D99AA0"],
        "description" => "Beige clair et lumineux, léger comme un nuage. Idéal pour la journée."
    ],
    [
        "id" => 6,
        "name" => "Moka Touch",
        "price" => 460,
        "category" => "Special",
        "new" => true,
        "image" => "images/moka-touch.jpg",
        "colors" => ["#2B2326", "#C96F7F"],
        "description" => "Une teinte moka chaleureuse, coupe structurée pour un look soigné."
    ],
    [
        "id" => 7,
        "name" => "Midnight",
        "price" => 500,
        "category" => "Special",
        "new" => false,
        "image" => "images/midnight.jpg",
        "colors" => ["#2B2326", "#4A4044"],
        "description" => "Noire et élégante, avec des détails fins. Notre pièce phare des soirées."
    ],
    [
        "id" => 8,
        "name" => "Sakura",
        "price" => 450,
        "category" => "Special",
        "new" => true,
        "image" => "images/sakura.jpg",
        "colors" => ["#C96F7F", "#E8A5AE"],
        "description" => "Rose cerisier, manches larges et voile assorti. Féminine et délicate."
    ]
];

$promises = ["Des matières de qualité", "Des coupes confortables", "Des designs exclusifs", "Fait avec amour"];

$faq = [
    "Quels sont les délais de livraison ?" => "La livraison prend généralement 2 à 4 jours partout au Maroc.",
    "Puis-je échanger un article ?" => "Oui, l'échange est possible sous 7 jours si l'article n'est pas porté.",
    "Comment choisir ma taille ?" => "Consulte le guide des tailles sur la page du produit, ou écris-nous sur WhatsApp.",
    "Vos abayas sont-elles opaques ?" => "Oui, nos tissus sont choisis pour être opaques et confortables."
];

$whatsapp = "212612345678"; // à remplacer par ton vrai numéro

// ---------- Filtre de la collection (?filter=Special) ----------
$filters = ["Tous", "Everyday", "Special", "Nouveautés"];
$filter = $_GET['filter'] ?? "Tous";
if (!in_array($filter, $filters)) {
    $filter = "Tous";
}

$filtered = [];
foreach ($products as $product) {
    if ($filter == "Tous") {
        $filtered[] = $product;
    } elseif ($filter == "Nouveautés" && $product['new']) {
        $filtered[] = $product;
    } elseif ($product['category'] == $filter) {
        $filtered[] = $product;
    }
}

// ---------- Nouvelle collection (4 produits max) ----------
$latest = [];
foreach ($products as $product) {
    if ($product['new'] && count($latest) < 4) {
        $latest[] = $product;
    }
}

// ---------- Page produit (?id=1) ----------
$selected = null;
if (isset($_GET['id'])) {
    foreach ($products as $product) {
        if ($product['id'] == $_GET['id']) {
            $selected = $product;
        }
    }
}

$sizes = ["S", "M", "L", "XL"];
$size = $_GET['size'] ?? "M";
if (!in_array($size, $sizes)) {
    $size = "M";
}
$qty = max(1, (int)($_GET['qty'] ?? 1));

if ($selected) {
    $message = "Bonjour, je veux commander " . $selected['name'] . " (taille " . $size . ") x" . $qty;
    $whatsappLink = "https://wa.me/" . $whatsapp . "?text=" . urlencode($message);
}

require_once "new template.php";
?>
