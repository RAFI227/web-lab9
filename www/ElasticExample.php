<?php
namespace App;
use App\ClientFactory;

class ElasticExample {
    private $client;

    public function __construct() {
        $host = getenv('ES_HOST') ?: 'elasticsearch';
        $port = getenv('ES_PORT') ?: '9200';
        $this->client = ClientFactory::make("http://{$host}:{$port}/");
    }

    public function indexDocument($index, $id, $data) {
        $r = $this->client->put("$index/_doc/$id", ['json' => $data]);
        return json_decode($r->getBody(), true);
    }

    public function search($index, $query) {
        $r = $this->client->get("$index/_search", [
            'json' => ['query' => ['match' => ['title' => $query]]]
        ]);
        return json_decode($r->getBody(), true);
    }

    public function deleteIndex($index) {
        try { $this->client->delete($index); } catch (\Exception $e) {}
    }
}
