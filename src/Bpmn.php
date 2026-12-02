<?php

declare(strict_types=1);

namespace IconifySet;

/**
 * @see https://icones.js.org/collection/bpmn
 */
enum Bpmn: string
{
    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:ad-hoc-marker */
    case AdHocMarker = 'bpmn:ad-hoc-marker';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:business-rule */
    case BusinessRule = 'bpmn:business-rule';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:business-rule-task */
    case BusinessRuleTask = 'bpmn:business-rule-task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:call-activity */
    case CallActivity = 'bpmn:call-activity';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:compensation-marker */
    case CompensationMarker = 'bpmn:compensation-marker';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:conditional-flow */
    case ConditionalFlow = 'bpmn:conditional-flow';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:connection */
    case Connection = 'bpmn:connection';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:connection-multi */
    case ConnectionMulti = 'bpmn:connection-multi';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:data-input */
    case DataInput = 'bpmn:data-input';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:data-object */
    case DataObject = 'bpmn:data-object';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:data-output */
    case DataOutput = 'bpmn:data-output';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:data-store */
    case DataStore = 'bpmn:data-store';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:default-flow */
    case DefaultFlow = 'bpmn:default-flow';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event */
    case EndEvent = 'bpmn:end-event';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-cancel */
    case EndEventCancel = 'bpmn:end-event-cancel';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-compensation */
    case EndEventCompensation = 'bpmn:end-event-compensation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-error */
    case EndEventError = 'bpmn:end-event-error';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-escalation */
    case EndEventEscalation = 'bpmn:end-event-escalation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-link */
    case EndEventLink = 'bpmn:end-event-link';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-message */
    case EndEventMessage = 'bpmn:end-event-message';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-multiple */
    case EndEventMultiple = 'bpmn:end-event-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-none */
    case EndEventNone = 'bpmn:end-event-none';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-signal */
    case EndEventSignal = 'bpmn:end-event-signal';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:end-event-terminate */
    case EndEventTerminate = 'bpmn:end-event-terminate';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:event-subprocess-expanded */
    case EventSubprocessExpanded = 'bpmn:event-subprocess-expanded';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway */
    case Gateway = 'bpmn:gateway';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway-complex */
    case GatewayComplex = 'bpmn:gateway-complex';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway-eventbased */
    case GatewayEventbased = 'bpmn:gateway-eventbased';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway-none */
    case GatewayNone = 'bpmn:gateway-none';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway-or */
    case GatewayOr = 'bpmn:gateway-or';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway-parallel */
    case GatewayParallel = 'bpmn:gateway-parallel';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:gateway-xor */
    case GatewayXor = 'bpmn:gateway-xor';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:group */
    case Group = 'bpmn:group';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:hand-tool */
    case HandTool = 'bpmn:hand-tool';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event */
    case IntermediateEvent = 'bpmn:intermediate-event';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-cancel */
    case IntermediateEventCatchCancel = 'bpmn:intermediate-event-catch-cancel';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-compensation */
    case IntermediateEventCatchCompensation = 'bpmn:intermediate-event-catch-compensation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-condition */
    case IntermediateEventCatchCondition = 'bpmn:intermediate-event-catch-condition';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-error */
    case IntermediateEventCatchError = 'bpmn:intermediate-event-catch-error';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-escalation */
    case IntermediateEventCatchEscalation = 'bpmn:intermediate-event-catch-escalation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-link */
    case IntermediateEventCatchLink = 'bpmn:intermediate-event-catch-link';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-message */
    case IntermediateEventCatchMessage = 'bpmn:intermediate-event-catch-message';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-multiple */
    case IntermediateEventCatchMultiple = 'bpmn:intermediate-event-catch-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-condition */
    case IntermediateEventCatchNonInterruptingCondition = 'bpmn:intermediate-event-catch-non-interrupting-condition';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-escalation */
    case IntermediateEventCatchNonInterruptingEscalation = 'bpmn:intermediate-event-catch-non-interrupting-escalation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-message */
    case IntermediateEventCatchNonInterruptingMessage = 'bpmn:intermediate-event-catch-non-interrupting-message';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-multiple */
    case IntermediateEventCatchNonInterruptingMultiple = 'bpmn:intermediate-event-catch-non-interrupting-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-parallel-multiple */
    case IntermediateEventCatchNonInterruptingParallelMultiple = 'bpmn:intermediate-event-catch-non-interrupting-parallel-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-signal */
    case IntermediateEventCatchNonInterruptingSignal = 'bpmn:intermediate-event-catch-non-interrupting-signal';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-non-interrupting-timer */
    case IntermediateEventCatchNonInterruptingTimer = 'bpmn:intermediate-event-catch-non-interrupting-timer';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-parallel-multiple */
    case IntermediateEventCatchParallelMultiple = 'bpmn:intermediate-event-catch-parallel-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-signal */
    case IntermediateEventCatchSignal = 'bpmn:intermediate-event-catch-signal';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-catch-timer */
    case IntermediateEventCatchTimer = 'bpmn:intermediate-event-catch-timer';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-non-interrupting */
    case IntermediateEventNonInterrupting = 'bpmn:intermediate-event-non-interrupting';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-none */
    case IntermediateEventNone = 'bpmn:intermediate-event-none';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-throw-compensation */
    case IntermediateEventThrowCompensation = 'bpmn:intermediate-event-throw-compensation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-throw-escalation */
    case IntermediateEventThrowEscalation = 'bpmn:intermediate-event-throw-escalation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-throw-link */
    case IntermediateEventThrowLink = 'bpmn:intermediate-event-throw-link';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-throw-message */
    case IntermediateEventThrowMessage = 'bpmn:intermediate-event-throw-message';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-throw-multiple */
    case IntermediateEventThrowMultiple = 'bpmn:intermediate-event-throw-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:intermediate-event-throw-signal */
    case IntermediateEventThrowSignal = 'bpmn:intermediate-event-throw-signal';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:lane */
    case Lane = 'bpmn:lane';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:lane-divide-three */
    case LaneDivideThree = 'bpmn:lane-divide-three';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:lane-divide-two */
    case LaneDivideTwo = 'bpmn:lane-divide-two';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:lane-insert-above */
    case LaneInsertAbove = 'bpmn:lane-insert-above';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:lane-insert-below */
    case LaneInsertBelow = 'bpmn:lane-insert-below';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:lasso-tool */
    case LassoTool = 'bpmn:lasso-tool';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:loop-marker */
    case LoopMarker = 'bpmn:loop-marker';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:manual */
    case Manual = 'bpmn:manual';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:manual-task */
    case ManualTask = 'bpmn:manual-task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:parallel-mi-marker */
    case ParallelMiMarker = 'bpmn:parallel-mi-marker';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:participant */
    case Participant = 'bpmn:participant';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:receive */
    case Receive = 'bpmn:receive';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:receive-task */
    case ReceiveTask = 'bpmn:receive-task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:screw-wrench */
    case ScrewWrench = 'bpmn:screw-wrench';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:script */
    case Script = 'bpmn:script';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:script-task */
    case ScriptTask = 'bpmn:script-task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:send */
    case Send = 'bpmn:send';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:send-task */
    case SendTask = 'bpmn:send-task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:sequential-mi-marker */
    case SequentialMiMarker = 'bpmn:sequential-mi-marker';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:service */
    case Service = 'bpmn:service';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:service-task */
    case ServiceTask = 'bpmn:service-task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:space-tool */
    case SpaceTool = 'bpmn:space-tool';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event */
    case StartEvent = 'bpmn:start-event';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-compensation */
    case StartEventCompensation = 'bpmn:start-event-compensation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-condition */
    case StartEventCondition = 'bpmn:start-event-condition';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-error */
    case StartEventError = 'bpmn:start-event-error';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-escalation */
    case StartEventEscalation = 'bpmn:start-event-escalation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-message */
    case StartEventMessage = 'bpmn:start-event-message';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-multiple */
    case StartEventMultiple = 'bpmn:start-event-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting */
    case StartEventNonInterrupting = 'bpmn:start-event-non-interrupting';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-condition */
    case StartEventNonInterruptingCondition = 'bpmn:start-event-non-interrupting-condition';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-escalation */
    case StartEventNonInterruptingEscalation = 'bpmn:start-event-non-interrupting-escalation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-message */
    case StartEventNonInterruptingMessage = 'bpmn:start-event-non-interrupting-message';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-multiple */
    case StartEventNonInterruptingMultiple = 'bpmn:start-event-non-interrupting-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-parallel-multiple */
    case StartEventNonInterruptingParallelMultiple = 'bpmn:start-event-non-interrupting-parallel-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-signal */
    case StartEventNonInterruptingSignal = 'bpmn:start-event-non-interrupting-signal';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-non-interrupting-timer */
    case StartEventNonInterruptingTimer = 'bpmn:start-event-non-interrupting-timer';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-none */
    case StartEventNone = 'bpmn:start-event-none';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-parallel-multiple */
    case StartEventParallelMultiple = 'bpmn:start-event-parallel-multiple';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-signal */
    case StartEventSignal = 'bpmn:start-event-signal';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:start-event-timer */
    case StartEventTimer = 'bpmn:start-event-timer';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:sub-process-marker */
    case SubProcessMarker = 'bpmn:sub-process-marker';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:subprocess-collapsed */
    case SubprocessCollapsed = 'bpmn:subprocess-collapsed';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:subprocess-expanded */
    case SubprocessExpanded = 'bpmn:subprocess-expanded';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:task */
    case Task = 'bpmn:task';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:task-none */
    case TaskNone = 'bpmn:task-none';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:text-annotation */
    case TextAnnotation = 'bpmn:text-annotation';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:transaction */
    case Transaction = 'bpmn:transaction';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:trash */
    case Trash = 'bpmn:trash';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:user */
    case User = 'bpmn:user';

    /** @see https://icones.js.org/collection/bpmn?icon=bpmn:user-task */
    case UserTask = 'bpmn:user-task';
}
