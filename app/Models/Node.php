<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Node extends Model
{
    protected $fillable = [
        'parent_id',
        'title',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the parent node
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Node::class, 'parent_id');
    }

    /**
     * Get all children nodes
     */
    public function children(): HasMany
    {
        return $this->hasMany(Node::class, 'parent_id');
    }

    /**
     * Get children recursively with depth limit
     */
    public function childrenRecursive($depth = null)
    {
        if ($depth === 0) {
            return collect();
        }

        return $this->children()->with(['childrenRecursive' => function ($query) use ($depth) {
            if ($depth !== null) {
                return $query->take(PHP_INT_MAX);
            }
        }])->get()->map(function ($child) use ($depth) {
            if ($depth !== null && $depth > 1) {
                $child->setRelation('children', $child->childrenRecursive($depth - 1));
            } elseif ($depth === null) {
                $child->setRelation('children', $child->childrenRecursive());
            }
            return $child;
        });
    }

    /**
     * Check if node has children
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * Scope to get root nodes (nodes without parent)
     */
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }
}
