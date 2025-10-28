<?php

namespace Database\Seeders;

use App\Models\Node;
use App\Services\NumberTranslationService;
use Illuminate\Database\Seeder;

class NodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing nodes
        Node::query()->delete();

        // Create a tree structure with multiple root nodes
        // Root nodes
        $this->createNode(1, null);
        $this->createNode(10, null);
        $this->createNode(20, null);

        // Children of node 1
        $this->createNode(2, 1);
        $this->createNode(3, 1);
        $this->createNode(4, 1);

        // Children of node 2
        $this->createNode(5, 2);
        $this->createNode(6, 2);

        // Children of node 3
        $this->createNode(7, 3);
        $this->createNode(8, 3);
        $this->createNode(9, 3);

        // Children of node 10
        $this->createNode(11, 10);
        $this->createNode(12, 10);
        $this->createNode(13, 10);

        // Children of node 11
        $this->createNode(14, 11);
        $this->createNode(15, 11);

        // Children of node 20
        $this->createNode(21, 20);
        $this->createNode(22, 20);

        // Children of node 21
        $this->createNode(23, 21);
        $this->createNode(24, 21);
        $this->createNode(25, 21);

        // Deeper level
        $this->createNode(26, 23);
        $this->createNode(27, 23);

        $this->command->info('Nodes seeded successfully!');
    }

    /**
     * Create a node with translated title
     */
    private function createNode(int $id, ?int $parentId): void
    {
        $title = NumberTranslationService::translate($id, 'en');
        
        Node::create([
            'id' => $id,
            'parent_id' => $parentId,
            'title' => $title,
        ]);
    }
}
