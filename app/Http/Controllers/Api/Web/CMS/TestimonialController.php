<?php

namespace App\Http\Controllers\Api\Web\CMS;

use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Exception;

class TestimonialController extends Controller
{
    use ApiResponse;

    // Get all testimonials
    public function index()
    {
        try {
            $testimonials = CMS::where('page', PageEnum::HOME->value)
                ->where('section', SectionEnum::TESTIMONIALS->value)
                ->latest()
                ->get();

            if ($testimonials->isEmpty()) {
                return $this->error([], 'No testimonials found', 404);
            }

            return $this->success($testimonials, 'Testimonials fetched successfully', 200);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    // Create a new testimonial
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:50',
            'sub_title' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::TESTIMONIALS->value;

            $counting = CMS::where('page', $validatedData['page'])->where('section', $validatedData['section'])->count();
            if ($counting >= 3) {
                return $this->error([], 'Maximum 3 items can be added', 400);
            }

            if ($request->hasFile('image')) {
                $validatedData['image'] = uploadImage($request->file('image'), 'cms/home/testimonials', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            CMS::create($validatedData);
            return $this->success([], 'Testimonial created successfully', 201);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    // Show testimonial details (for editing)
    public function show(string $id)
    {
        try {
            $testimonial = CMS::where('page', PageEnum::HOME)->where('section',SectionEnum::TESTIMONIALS)->findOrFail($id);
            return $this->success($testimonial, 'Testimonial fetched successfully', 200);
        } catch (Exception $e) {
            return $this->error([], 'Testimonial not found', 404);
        }
    }

    // Update testimonial
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'nullable|string|max:50',
            'sub_title' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $testimonial = CMS::findOrFail($id);

            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::TESTIMONIALS->value;

            if ($request->hasFile('image')) {
                if (isset($testimonial->image)) {
                    deleteImage($testimonial->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'cms/home/testimonials', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            $testimonial->update($validatedData);
            return $this->success([], 'Testimonial updated successfully', 200);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    // Delete a testimonial
    public function destroy(string $id)
    {
        try {
            $testimonial = CMS::findOrFail($id);

            if ($testimonial->image && file_exists(public_path($testimonial->image))) {
                deleteImage(public_path($testimonial->image));
            }

            $testimonial->delete();
            return $this->success([], 'Testimonial deleted successfully', 200);
        } catch (Exception $e) {
            return $this->error([], 'Failed to delete testimonial', 500);
        }
    }

    // Toggle the status of the testimonial (active/inactive)
    public function status(int $id)
    {
        try {
            $testimonial = CMS::findOrFail($id);
            $testimonial->status = $testimonial->status === 'active' ? 'inactive' : 'active';
            $testimonial->save();

            return $this->success($testimonial, 'Testimonial status changed successfully', 200);
        } catch (Exception $e) {
            return $this->error([], 'Failed to change status', 500);
        }
    }
}

