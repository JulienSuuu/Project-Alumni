<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\base\BuilderInterface;

/**
 * Typage d'enrichissement permettant de compléter ou muter l'état d'un {@see BuilderInterface}
 * à partir d'un objet source.
 *
 * Les implémentations concrètes sont typiquement regroupées et injectées via
 * `#[InjectArray]` au sein de factories d'assemblage (ex. {@see \WebApp\Factory\ProfilFactory}).
 *
 * @template E of object Type de l'objet source servant à l'enrichissement (ex. entité ou DTO).
 * @template B of BuilderInterface Type du builder cible à renseigner.
 */
interface EnricherInterface
{}
