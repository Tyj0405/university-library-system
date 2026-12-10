<?php

declare(strict_types=1);

namespace App\Infrastructure;


use Doctrine\ORM\AbstractQuery;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\QueryBuilder;
use Omines\DataTablesBundle\Adapter\AdapterQuery;
use Omines\DataTablesBundle\Adapter\Doctrine\ORMAdapter;
use Omines\DataTablesBundle\Column\AbstractColumn;
use Override;
use Traversable;

final class GroupedByORMAdapter extends ORMAdapter
{
    /** @var AbstractQuery::HYDRATE_* */
    protected int $hydrationMode;

    #[Override]
    public function configure(array $options): void
    {
        parent::configure($options);

        $this->hydrationMode = $options['hydrate'] ?? AbstractQuery::HYDRATE_OBJECT;
    }

    #[Override]
    protected function prepareQuery(AdapterQuery $query): void
    {
        try {
            parent::prepareQuery($query);
        } catch (NoResultException) {
            $query->setTotalRows(0);
            $query->setFilteredRows(0);
        }
        $query->setIdentifierPropertyPath(null);
    }

    /**
     * @param AdapterQuery $query
     * @return Traversable<mixed>
     */
    #[Override]
    protected function getResults(AdapterQuery $query): Traversable
    {
        /** @var QueryBuilder $builder */
        $builder = $query->get('qb');
        $state = $query->getState();

        // Apply definitive view state for current 'page' of the table
        foreach ($state->getOrderBy() as list($column, $direction)) {
            if ($column->isOrderable()) {
                $builder->addOrderBy($column->getOrderField(), $direction);
            }
        }
        if ($state->getLength() > 0) {
            $builder
                ->setFirstResult($state->getStart())
                ->setMaxResults($state->getLength());
        }

        /**
         * Use foreach instead of iterate to prevent group by from crashing
         */
        foreach ($builder->getQuery()->getResult($this->hydrationMode) as $result) {
            /**
             * Return everything instead of first element
             */
            yield $result;
        }
    }
}
