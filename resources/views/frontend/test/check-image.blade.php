<table>

    @foreach($articles as $index => $article)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>
                <a target="_blank" href="https://daichi.starseed.fr/control/news/{{ $article->page_id }}/edit">
                    https://daichi.starseed.fr/control/news/{{ $article->page_id }}/edit</a>
            </td>
            <td>{{ $article->name }}</td>
        </tr>
    @endforeach

</table>
