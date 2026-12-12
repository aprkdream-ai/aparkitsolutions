<ol class="timeline">
    @foreach ([
        ['compass', txt('common.business-discovery'), txt('common.understand-business-objectives-operational-challenges-and')],
        ['target', txt('common.requirement-analysis'), txt('common.identify-workflows-user-roles-integrations-permissions')],
        ['layers', txt('common.architecture-planning'), txt('common.define-system-architecture-database-design-technology')],
        ['code', txt('common.design-development'), txt('common.create-responsive-interfaces-and-develop-secure')],
        ['shield', txt('common.testing-deployment'), txt('common.perform-functional-testing-security-checks-performance')],
        ['refresh', txt('common.continuous-improvement'), txt('common.provide-maintenance-monitoring-optimization-and-future')],
    ] as $i => [$icon, $title, $text])
        <li>
            <span class="timeline-node"><x-icon :name="$icon" /></span>
            <span class="timeline-step">{{ txt('common.step') }} {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <p class="timeline-title">{{ $title }}</p>
            <p>{{ $text }}</p>
        </li>
    @endforeach
</ol>
