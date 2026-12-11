{{--
    Grade -> classroom -> section dependent dropdowns, filled from $grades (with classrooms.sections).
    Markup: a container with [data-cascade] holding selects .js-grade, .js-classroom, .js-section.
    Each select's data-placeholder is used as its first (empty) option.
--}}
@php
    $cascadeTree = $grades->map(function ($g) {
            return ['id' => $g->id, 'classrooms' => $g->classrooms->map(function ($c) {
                return ['id' => $c->id, 'name' => $c->name, 'sections' => $c->sections->map->only('id', 'name')->values()];
            })->values()];
        })->values();
@endphp
<script>
    (function () {
        var tree = @json($cascadeTree);

        function find(list, id) {
            return (list || []).filter(function (x) { return String(x.id) === String(id); })[0];
        }

        function fill($select, items) {
            var $first = $('<option value="">').text($select.data('placeholder'));
            $select.empty().append($first);
            $.each(items || [], function (i, item) {
                $select.append($('<option>').val(item.id).text(item.name));
            });
        }

        $(document).on('change', '[data-cascade] .js-grade', function () {
            var $box = $(this).closest('[data-cascade]');
            var grade = find(tree, $(this).val());
            fill($box.find('.js-classroom'), grade && grade.classrooms);
            fill($box.find('.js-section'), []);
        });

        $(document).on('change', '[data-cascade] .js-classroom', function () {
            var $box = $(this).closest('[data-cascade]');
            var grade = find(tree, $box.find('.js-grade').val());
            var classroom = find(grade && grade.classrooms, $(this).val());
            fill($box.find('.js-section'), classroom && classroom.sections);
        });
    })();
</script>
