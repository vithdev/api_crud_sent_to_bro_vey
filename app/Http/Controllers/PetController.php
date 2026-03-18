<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pet;

class PetController extends Controller
{
    // GET all pets
    public function pet(){
        $pets = Pet::all();
        return response()->json([
            'data'=>$pets,
            'status'=>200,
            'message'=>'get data successfully!!'

        ]);
    }
    public function insert(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'gender' => 'required',
            'age' => 'integer | required'
           
        ]);
        if($request->hasFile('image')){
            $file = $request->file('image');
           $fileName = $file->getClientOriginalName();
            $file->move(('image'),$fileName);
            $data['image'] =url('image/'.$fileName);
        }
        Pet::create($data);
        return response()->json([
            'data'=>$data,
            'status'=>200,
            'message'=>'insert data successfully!!'
        ]);

       
    }
    
     public function update(Request $request,$id){
            $update=Pet::findOrFail($id);
            $data=$request->validate([
                'name' => 'required',
                'gender' => 'required',
                'age' => 'integer | required'
            ]);

            if($request->hasFile('image')){
                $file = $request->file('image');
                $fileName = $file->getClientOriginalName();
                $file->move(('image'),$fileName);
                $data['image'] =url('image/'.$fileName);
            }else{
                $data['image']=$update->image;
            }
            $update->update($data);
            return response()->json([
                'data'=>$data,
                'status'=>200,
                'message'=>'update data successfully!!'
            ]);
        }

        public function delete($id){
            $delete=Pet::findOrFail($id);
            $delete->delete();
            return response()->json([
                'data'=>$delete,
                'status'=>200,
                'message'=>'delete data successfully!!'
            ]);
        }
}