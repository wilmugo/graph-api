<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Node;
use App\Services\NumberTranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

/**
 * @OA\Info(
 *     title="Graph API - Tree Node Management",
 *     version="1.0.0",
 *     description="API REST para navegación y operaciones en un árbol de nodos",
 *     @OA\Contact(
 *         email="reclutamiento+test@grupoapok.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 * 
 * @OA\Parameter(
 *     parameter="AcceptLanguage",
 *     name="Accept-Language",
 *     in="header",
 *     description="Idioma en formato ISO 639-1 (en, es, fr)",
 *     required=false,
 *     @OA\Schema(type="string", example="es")
 * )
 * 
 * @OA\Parameter(
 *     parameter="Timezone",
 *     name="Timezone",
 *     in="header",
 *     description="Zona horaria (ej: America/New_York, Europe/Madrid)",
 *     required=false,
 *     @OA\Schema(type="string", example="America/New_York")
 * )
 * 
 * @OA\Schema(
 *     schema="Node",
 *     type="object",
 *     title="Node",
 *     description="Nodo del árbol",
 *     @OA\Property(property="id", type="integer", example=1, description="ID único del nodo"),
 *     @OA\Property(property="parent", type="integer", nullable=true, example=null, description="ID del nodo padre"),
 *     @OA\Property(property="title", type="string", example="one", description="Título del nodo (traducido según idioma)"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2022-10-21 00:00:00", description="Fecha de creación (en zona horaria solicitada)"),
 *     @OA\Property(
 *         property="children",
 *         type="array",
 *         description="Nodos hijos (opcional, según profundidad)",
 *         @OA\Items(ref="#/components/schemas/Node")
 *     )
 * )
 */
class NodeController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/nodes",
     *     summary="Listar nodos raíz (sin padre)",
     *     tags={"Nodes"},
     *     @OA\Parameter(ref="#/components/parameters/AcceptLanguage"),
     *     @OA\Parameter(ref="#/components/parameters/Timezone"),
     *     @OA\Parameter(
     *         name="depth",
     *         in="query",
     *         description="Profundidad de hijos a incluir (opcional, por defecto solo hijos directos)",
     *         required=false,
     *         @OA\Schema(type="integer", example=2)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de nodos raíz",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/Node")
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $depth = $request->query('depth', 1);
        $locale = $request->attributes->get('locale', 'en');
        $timezone = $request->attributes->get('timezone', 'UTC');

        $nodes = Node::roots()->get();

        $formattedNodes = $nodes->map(function ($node) use ($depth, $locale, $timezone) {
            return $this->formatNode($node, $locale, $timezone, $depth);
        });

        return response()->json([
            'success' => true,
            'data' => $formattedNodes
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/nodes",
     *     summary="Crear un nuevo nodo",
     *     tags={"Nodes"},
     *     @OA\Parameter(ref="#/components/parameters/AcceptLanguage"),
     *     @OA\Parameter(ref="#/components/parameters/Timezone"),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"id"},
     *             @OA\Property(property="id", type="integer", example=1, description="ID único del nodo"),
     *             @OA\Property(property="parent_id", type="integer", example=null, description="ID del nodo padre (null para nodo raíz)")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Nodo creado exitosamente",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Node created successfully"),
     *             @OA\Property(property="data", ref="#/components/schemas/Node")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Error de validación",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation error"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo padre no encontrado",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Parent node not found")
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|unique:nodes,id',
            'parent_id' => 'nullable|integer|exists:nodes,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $locale = $request->attributes->get('locale', 'en');
        $timezone = $request->attributes->get('timezone', 'UTC');

        // Verify parent exists if provided
        if ($request->parent_id) {
            $parent = Node::find($request->parent_id);
            if (!$parent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parent node not found'
                ], 404);
            }
        }

        // Translate ID to title
        $title = NumberTranslationService::translate($request->id, $locale);

        $node = Node::create([
            'id' => $request->id,
            'parent_id' => $request->parent_id,
            'title' => $title,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Node created successfully',
            'data' => $this->formatNode($node, $locale, $timezone)
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/nodes/{id}",
     *     summary="Obtener un nodo específico",
     *     tags={"Nodes"},
     *     @OA\Parameter(ref="#/components/parameters/AcceptLanguage"),
     *     @OA\Parameter(ref="#/components/parameters/Timezone"),
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del nodo",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Nodo encontrado",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Node")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo no encontrado",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Node not found")
     *         )
     *     )
     * )
     */
    public function show(Request $request, $id)
    {
        $node = Node::find($id);

        if (!$node) {
            return response()->json([
                'success' => false,
                'message' => 'Node not found'
            ], 404);
        }

        $locale = $request->attributes->get('locale', 'en');
        $timezone = $request->attributes->get('timezone', 'UTC');

        return response()->json([
            'success' => true,
            'data' => $this->formatNode($node, $locale, $timezone)
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/nodes/{id}/children",
     *     summary="Listar hijos de un nodo",
     *     tags={"Nodes"},
     *     @OA\Parameter(ref="#/components/parameters/AcceptLanguage"),
     *     @OA\Parameter(ref="#/components/parameters/Timezone"),
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del nodo padre",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="depth",
     *         in="query",
     *         description="Profundidad de hijos a incluir (opcional, por defecto solo hijos directos)",
     *         required=false,
     *         @OA\Schema(type="integer", example=2)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de nodos hijos",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/Node")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo no encontrado",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Node not found")
     *         )
     *     )
     * )
     */
    public function children(Request $request, $id)
    {
        $node = Node::find($id);

        if (!$node) {
            return response()->json([
                'success' => false,
                'message' => 'Node not found'
            ], 404);
        }

        $depth = $request->query('depth', 1);
        $locale = $request->attributes->get('locale', 'en');
        $timezone = $request->attributes->get('timezone', 'UTC');

        $children = $depth > 1 
            ? $node->childrenRecursive($depth - 1)
            : $node->children;

        $formattedChildren = $children->map(function ($child) use ($locale, $timezone, $depth) {
            return $this->formatNode($child, $locale, $timezone, $depth > 1 ? $depth - 1 : 0);
        });

        return response()->json([
            'success' => true,
            'data' => $formattedChildren
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/nodes/{id}",
     *     summary="Eliminar un nodo",
     *     tags={"Nodes"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del nodo a eliminar",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Nodo eliminado exitosamente",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Node deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="El nodo tiene hijos y no puede ser eliminado",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Cannot delete node with children")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo no encontrado",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Node not found")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        $node = Node::find($id);

        if (!$node) {
            return response()->json([
                'success' => false,
                'message' => 'Node not found'
            ], 404);
        }

        if ($node->hasChildren()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete node with children'
            ], 400);
        }

        $node->delete();

        return response()->json([
            'success' => true,
            'message' => 'Node deleted successfully'
        ]);
    }

    /**
     * Format node with translations and timezone
     */
    private function formatNode($node, $locale, $timezone, $depth = 0)
    {
        $formatted = [
            'id' => $node->id,
            'parent' => $node->parent_id,
            'title' => NumberTranslationService::translate($node->id, $locale),
            'created_at' => Carbon::parse($node->created_at)
                ->setTimezone($timezone)
                ->format('Y-m-d H:i:s'),
        ];

        if ($depth > 0 && isset($node->children)) {
            $formatted['children'] = $node->children->map(function ($child) use ($locale, $timezone, $depth) {
                return $this->formatNode($child, $locale, $timezone, $depth - 1);
            });
        }

        return $formatted;
    }
}
