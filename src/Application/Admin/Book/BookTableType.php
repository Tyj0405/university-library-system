<?php

declare(strict_types=1);

namespace App\Application\Admin\Book;

use App\Entity\Book;
use Doctrine\ORM\QueryBuilder;
use Omines\DataTablesBundle\Adapter\Doctrine\ORM\SearchCriteriaProvider;
use Omines\DataTablesBundle\Adapter\Doctrine\ORMAdapter;
use Omines\DataTablesBundle\Column\DateTimeColumn;
use Omines\DataTablesBundle\Column\TextColumn;
use Omines\DataTablesBundle\DataTable;
use Omines\DataTablesBundle\DataTableTypeInterface;
use Override;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * @api
 */
final readonly class BookTableType implements DataTableTypeInterface
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
    )
    {
    }

    public function GenerateLink(int $value): string
    {
        $href = $this->urlGenerator->generate('app_admin_book', ['id' => $value]);

        return "<a class='stretched-link theme-inverse underline-opacity-20 hover:underline-opacity-100' href='$href'>#$value</a>";
    }

    #[Override]
    public function configure(DataTable $dataTable, array $options): void
    {
        $dataTable
            ->add('id', TextColumn::class, ['label' => 'ID', 'render' => [$this, 'GenerateLink']])
            ->add('book', TextColumn::class, ['label' => 'Book', 'field' => 'alias.name'])
            ->add('format', TextColumn::class, ['label' => 'Format', 'field' => 'format.label', 'globalSearchable' => false])
            ->add('condition', TextColumn::class, ['label' => 'Condition', 'field' => 'condition.label', 'globalSearchable' => false])
            ->add('shelfLocation', TextColumn::class, ['label' => 'Location', 'globalSearchable' => false])
            ->add('comment', TextColumn::class, ['label' => 'Comment', 'globalSearchable' => false])
            ->add('updatedAt', DateTimeColumn::class, ['label' => 'Last updated at', 'format' => 'Y-m-d H:i:s', 'globalSearchable' => false])
            ->add('createdAt', DateTimeColumn::class, ['label' => 'Initial entry at', 'format' => 'Y-m-d H:i:s', 'globalSearchable' => false])
            ->createAdapter(ORMAdapter::class, [
                'entity' => Book::class,
                'query' => [
                    function (QueryBuilder $builder) {
                        $builder
                            ->select('book', 'condition', 'edition', 'format', 'aliasSet', 'primary', 'alias')
                            ->from(Book::class, 'book')
                            ->join('book.condition', 'condition')
                            ->join('book.edition', 'edition')
                            ->leftJoin('edition.format', 'format')
                            ->join('edition.aliasSet', 'aliasSet')
                            ->join('aliasSet.primary', 'primary')
                            ->join('primary.alias', 'alias');
                    },
                    new SearchCriteriaProvider(),
                ]
            ]);
    }
}
