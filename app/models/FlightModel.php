<?php

declare(strict_types=1);

class FlightModel
{
    public function search(array $filters): array
    {
        $sql = "SELECT\n                    id,\n                    flight_no,\n                    airline,\n                    origin,\n                    destination,\n                    depart_date,\n                    TIME_FORMAT(depart_time, '%H:%i') AS depart_time,\n                    TIME_FORMAT(arrive_time, '%H:%i') AS arrive_time,\n                    duration_minutes,\n                    stops,\n                    price\n                FROM flights\n                WHERE 1=1";
        $params = [];

        if (!empty($filters['origin'])) {
            $sql .= ' AND origin LIKE :origin';
            $params[':origin'] = '%' . $filters['origin'] . '%';
        }

        if (!empty($filters['destination'])) {
            $sql .= ' AND destination LIKE :destination';
            $params[':destination'] = '%' . $filters['destination'] . '%';
        }

        if (!empty($filters['depart_date'])) {
            $sql .= ' AND depart_date = :depart_date';
            $params[':depart_date'] = $filters['depart_date'];
        }

        if (!empty($filters['airline'])) {
            $sql .= ' AND airline = :airline';
            $params[':airline'] = $filters['airline'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= ' AND price <= :max_price';
            $params[':max_price'] = $filters['max_price'];
        }

        if (!empty($filters['stops'])) {
            $placeholders = [];
            foreach ($filters['stops'] as $index => $stop) {
                $key = ':stop' . $index;
                $placeholders[] = $key;
                $params[$key] = $stop;
            }
            $sql .= ' AND stops IN (' . implode(', ', $placeholders) . ')';
        }

        $sql .= ' ORDER BY ' . $this->orderClause($filters['sort']) . ' LIMIT 50';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    private function orderClause(string $sort): string
    {
        switch ($sort) {
            case 'price_desc':
                return 'price DESC';
            case 'duration_asc':
                return 'duration_minutes ASC';
            default:
                return 'price ASC';
        }
    }
}
