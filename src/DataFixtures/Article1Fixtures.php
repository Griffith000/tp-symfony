<?php

namespace App\DataFixtures;

use App\Entity\Article1;
use App\Entity\Category;
use App\Entity\Comment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class Article1Fixtures extends Fixture
{
    private array $categories = ['Tech', 'Sport', 'Cuisine', 'Voyage', 'Musique'];

    private array $authors = ['Alice', 'Bob', 'Charlie', 'Diana', 'Eve'];

    private array $articleContents = [
        "Le développement web moderne repose sur une multitude de technologies en constante évolution. Des frameworks comme Symfony permettent aux développeurs de structurer leurs applications de manière robuste et maintenable. La séparation des préoccupations, l'injection de dépendances et le principe DRY sont autant de concepts fondamentaux qui guident la conception de logiciels de qualité.\n\nAujourd'hui, les architectures orientées services et les API REST dominent le paysage du développement backend. Les développeurs doivent maîtriser non seulement les langages de programmation, mais aussi les outils DevOps, les bases de données relationnelles et NoSQL, ainsi que les bonnes pratiques de sécurité. L'apprentissage continu est devenu une nécessité dans ce domaine en perpétuel mouvement.\n\nLa communauté open source joue un rôle central dans l'écosystème du développement. Des millions de contributeurs à travers le monde améliorent chaque jour des bibliothèques et des frameworks utilisés par des entreprises du monde entier. Cette collaboration mondiale est l'une des grandes forces du développement logiciel contemporain.",
        "Le sport de haut niveau exige une préparation physique et mentale sans faille. Les athlètes de classe mondiale consacrent des années d'entraînement intensif pour atteindre l'excellence dans leur discipline. La nutrition, la récupération et la gestion du stress sont des piliers essentiels de la performance sportive moderne.\n\nLes avancées scientifiques ont transformé la façon dont les entraîneurs préparent leurs équipes. L'analyse des données biométriques, les simulations tactiques assistées par ordinateur et les techniques de visualisation mentale font désormais partie de l'arsenal des staffs professionnels. La technologie s'est imposée comme un allié incontournable dans la quête de la victoire.\n\nAu-delà de la performance pure, le sport véhicule des valeurs essentielles comme le dépassement de soi, le respect de l'adversaire et l'esprit d'équipe. Ces valeurs transcendent le terrain et influencent positivement la vie quotidienne de millions de pratiquants amateurs à travers le monde entier.",
        "La gastronomie française est reconnue mondialement comme l'une des plus riches et des plus raffinées. Des techniques ancestrales transmises de génération en génération côtoient aujourd'hui des approches innovantes issues de la cuisine moléculaire. Les chefs contemporains réinterprètent les classiques avec créativité tout en respectant les fondamentaux du goût.\n\nLe terroir joue un rôle primordial dans la cuisine française. Chaque région possède ses spécialités, ses produits emblématiques et ses traditions culinaires propres. De la bouillabaisse marseillaise au cassoulet toulousain, en passant par la choucroute alsacienne, la diversité gastronomique du pays est un patrimoine culturel d'une richesse inestimable.\n\nLa cuisine est avant tout un art du partage et de la convivialité. Les repas en famille ou entre amis sont des moments privilégiés qui renforcent les liens sociaux. La table est un lieu de célébration, de discussion et de transmission culturelle qui occupe une place centrale dans la société française depuis des siècles.",
        "Le voyage est l'une des expériences les plus enrichissantes qu'un être humain puisse vivre. Découvrir de nouvelles cultures, goûter des cuisines inconnues et rencontrer des personnes aux parcours différents élargit considérablement notre vision du monde. Chaque voyage est une opportunité de remettre en question nos certitudes et d'apprendre à voir la réalité sous de nouveaux angles.\n\nLa planification d'un voyage nécessite de la rigueur et de l'organisation, mais aussi une certaine flexibilité pour s'adapter aux imprévus. Les voyageurs expérimentés savent que les meilleures aventures naissent souvent des hasards et des détours non planifiés. Se perdre dans une ruelle d'une ville inconnue peut mener aux découvertes les plus mémorables de tout un périple.\n\nL'impact environnemental du tourisme est une préoccupation croissante dans notre époque de conscience écologique. Le voyage responsable et durable est une approche qui gagne en popularité, incitant les voyageurs à privilégier les transports moins polluants, les hébergements éco-responsables et les expériences qui bénéficient aux communautés locales.",
        "La musique est un langage universel qui transcende les barrières culturelles et linguistiques. Des rythmes africains aux mélodies classiques européennes, en passant par le jazz américain et la musique électronique contemporaine, la diversité des expressions musicales reflète la richesse infinie de la créativité humaine.\n\nL'avènement du numérique a profondément transformé l'industrie musicale. Les plateformes de streaming ont démocratisé l'accès à la musique tout en bouleversant les modèles économiques traditionnels. Les artistes indépendants peuvent désormais atteindre un public mondial sans passer par les grandes maisons de disques, ce qui a radicalement changé le paysage de la création musicale.\n\nJouer d'un instrument de musique procure des bénéfices cognitifs et émotionnels prouvés scientifiquement. L'apprentissage musical développe la mémoire, la coordination motrice et la sensibilité artistique. De nombreuses études ont démontré que les enfants qui pratiquent la musique réussissent mieux dans leurs études et développent une plus grande intelligence émotionnelle.",
    ];

    private array $commentContents = [
        "Cet article m'a vraiment ouvert les yeux sur le sujet. Je n'avais jamais envisagé les choses sous cet angle auparavant. La façon dont l'auteur explique les concepts complexes avec des exemples concrets rend la lecture très accessible. Je vais certainement partager cet article avec mes collègues qui s'intéressent à ce domaine.",
        "Très bonne analyse, même si je ne suis pas totalement d'accord avec certains points soulevés. Notamment, je pense que la situation est plus nuancée que ce qui est présenté ici. Cela dit, la qualité de la rédaction et la profondeur de la recherche sont indéniables. Continuez comme ça, c'est un plaisir de vous lire !",
        "Je lis ce blog depuis plusieurs mois et la qualité ne cesse de s'améliorer. Cet article est particulièrement bien documenté et les sources citées sont sérieuses. Le sujet est traité avec une rigueur intellectuelle appréciable. J'attends avec impatience le prochain article sur ce thème fascinant.",
    ];

    public function load(ObjectManager $manager): void
    {
        // Create categories
        $categoryObjects = [];
        foreach ($this->categories as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categoryObjects[] = $category;
        }

        // Create articles with comments
        for ($i = 1; $i <= 10; $i++) {
            $article = new Article1();
            $article->setName("Titre de l'article n° $i");
            $article->setContent($this->articleContents[($i - 1) % count($this->articleContents)]);
            $article->setCategory($categoryObjects[($i - 1) % count($categoryObjects)]);
            $article->setImageUrl("https://picsum.photos/seed/article{$i}/800/400");
            $manager->persist($article);

            // 3 comments per article
            for ($j = 1; $j <= 3; $j++) {
                $comment = new Comment();
                $comment->setTitle("Commentaire $j sur l'article $i");
                $comment->setContent($this->commentContents[($j - 1) % count($this->commentContents)]);
                $comment->setAuthor($this->authors[($j - 1) % count($this->authors)]);
                $comment->setCreatedAt(new \DateTimeImmutable("-$j days"));
                $comment->setArticle($article);
                $manager->persist($comment);
            }
        }

        $manager->flush();
    }
}
