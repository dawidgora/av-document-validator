<?php

declare(strict_types=1);

use DocumentValidation\Document;
use DocumentValidation\DocumentValidator;
use DocumentValidation\InMemoryTenantRuleProvider;
use DocumentValidation\Rule\MaxDocumentSize;
use DocumentValidation\Rule\NonBlankContent;
use DocumentValidation\Rule\ProhibitedWords;
use DocumentValidation\Rule\RequiredMetadataFields;

require dirname(__DIR__) . '/vendor/autoload.php';

$validator = new DocumentValidator(new InMemoryTenantRuleProvider([
    'tenant-a' => [
        new MaxDocumentSize(1024),
        new RequiredMetadataFields(['title']),
        new NonBlankContent(),
    ],
    'tenant-b' => [
        new MaxDocumentSize(1024),
        new RequiredMetadataFields(['title', 'author']),
        new ProhibitedWords(['draft']),
    ],
    'tenant-c' => [
        new MaxDocumentSize(16),
    ],
]));

$documents = [
    new Document(
        id: 'doc-1',
        tenantId: 'tenant-a',
        content: 'DRAFT: Quarterly report',
        metadata: ['title' => 'Quarterly report'],
    ),
    new Document(
        id: 'doc-2',
        tenantId: 'tenant-b',
        content: 'DRAFT: Quarterly report',
        metadata: ['title' => 'Quarterly report'],
    ),
    new Document(
        id: 'doc-3',
        tenantId: 'tenant-a',
        content: " \t\n",
        metadata: ['title' => 'Quarterly report'],
    ),
    new Document(
        id: 'doc-4',
        tenantId: 'tenant-c',
        content: 'DRAFT: Quarterly report',
        metadata: ['title' => 'Quarterly report'],
    ),
];

foreach ($documents as $document) {
    $result = $validator->validate($document);

    printf(
        "%s (%s): %s\n",
        $document->id,
        $document->tenantId,
        $result->isValid ? 'accepted' : 'rejected',
    );

    foreach ($result->errors as $error) {
        printf("  - %s\n", $error);
    }
}
