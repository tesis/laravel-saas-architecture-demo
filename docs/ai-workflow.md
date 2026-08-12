# Working with AI tools

Parts of this repository were scaffolded and iterated on with AI assistance.
This note explains how, so the engineering judgement behind it is visible
rather than implicit.

## Where AI helps

- **Boilerplate and repetition** — Form Requests, Resources, factory
  definitions, and test scaffolding follow a small number of established
  shapes. An AI assistant is fast at producing the first draft of a class
  that fits an existing pattern (e.g. "another Action like
  `RecordHarvestAction`, but for confirming a diagnosis").
- **Coverage breadth** — once the core business rules are decided, generating
  the full set of edge-case tests for them (empty input, unauthorized access,
  boundary values) is a good fit for AI assistance, provided each test is
  then read and checked against the actual rule it claims to verify.
- **Explaining unfamiliar code** — summarizing what an existing class does
  before deciding whether/how to change it.

## Where engineering judgement stays the source of truth

- **What the domain rules actually are.** Whether harvesting an ended
  planting should be a 422 or a no-op, whether a low-confidence AI suggestion
  should ever auto-confirm, what counts as immutable history — these are
  product/domain decisions an AI assistant cannot make correctly without
  being told the answer, because they depend on constraints that aren't in
  the code (see `docs/decisions.md`).
- **Whether a suggested abstraction earns its place.** AI-generated code
  tends toward extra layers and defensive handling for cases that can't
  happen. Each Action, Service, and Value Object in this repo exists because
  it removes a concrete duplication or enforces a real invariant, not because
  it matches a template.
- **Tests are read, not just generated.** A generated test that passes but
  doesn't actually exercise the rule it names is worse than no test — it's
  reviewed for whether it would actually fail if the rule were broken.
- **Code review remains human.** Nothing here is treated as correct because
  an AI produced it; it's treated as correct because it was read, run, and
  checked against the requirement it claims to satisfy.

This repository's own internal development instructions/prompts are not
included here — this note describes the working method, not the private
configuration behind it.
