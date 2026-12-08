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

class BookTableType implements DataTableTypeInterface
{
    #[Override]
    public function configure(DataTable $dataTable, array $options): void
    {
        $dataTable
            ->add('id', TextColumn::class, ['label' => 'ID'])
            ->add('edition', TextColumn::class, ['label' => 'Edition', 'field' => 'a.name'])
            ->add('condition', TextColumn::class, ['label' => 'Condition', 'field' => 'c.label', 'globalSearchable' => false])
            ->add('shelfLocation', TextColumn::class, ['label' => 'Location', 'globalSearchable' => false])
            ->add('comment', TextColumn::class, ['label' => 'Comment', 'globalSearchable' => false])
            ->add('updatedAt', DateTimeColumn::class, ['label' => 'Last updated at', 'format' => 'Y-m-d'])
            ->createAdapter(ORMAdapter::class, [
                'entity' => Book::class,
                'query' => [
                    function (QueryBuilder $builder) {
                        $builder
                            ->select('b')
                            ->addSelect('c')
                            ->addSelect('e')
                            ->addSelect('aset')
                            ->addSelect('a')
                            ->from(Book::class, 'b')
                            ->join('b.condition', 'c')
                            ->join('b.edition', 'e')
                            ->join('e.aliasSet', 'aset')
                            ->join('aset.primary', 'a');
                    },
                    new SearchCriteriaProvider(),
                ]
            ]);
    }
}
