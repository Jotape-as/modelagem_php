<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currentYear = date('Y');

        return [
            'title'        => 'required|string|max:255',
            'artist'       => 'required|string',
            'release_year' => "required|integer|between:1900,{$currentYear}",
            'genre'        => 'required|in:Rock,Pop,Jazz,Samba,Hip Hop', // Lista pré-definida de exemplo
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'Ei, o álbum precisa de um nome!',
            'title.max'             => 'O título do álbum não pode passar de 255 caracteres.',
            'artist.required'       => 'Quem é o artista ou banda deste álbum?',
            'release_year.required' => 'O ano de lançamento é obrigatório.',
            'release_year.between'  => 'O ano deve ser entre 1900 e o ano atual.',
            'genre.required'        => 'Selecione um gênero musical.',
            'genre.in'              => 'O gênero selecionado é inválido.',
        ];
    }
}