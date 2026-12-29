<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * KillWorkflowRun请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID，可通过 ListWorkspaces 获取。必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，可通过 ListWorkspaces 获取。必填</p>
 * @method string getWorkflowId() 获取<p>工作流ID，可通过 ListWorkflows 获取。必填</p>
 * @method void setWorkflowId(string $WorkflowId) 设置<p>工作流ID，可通过 ListWorkflows 获取。必填</p>
 * @method array getWorkflowRunIds() 获取<p>待终止的工作流运行ID列表，可通过 ListWorkflowRuns 获取</p>
 * @method void setWorkflowRunIds(array $WorkflowRunIds) 设置<p>待终止的工作流运行ID列表，可通过 ListWorkflowRuns 获取</p>
 * @method boolean getKillAllRuns() 获取<p>是否终止该工作流下所有未进入终态的运行。非必填，默认 false</p>
 * @method void setKillAllRuns(boolean $KillAllRuns) 设置<p>是否终止该工作流下所有未进入终态的运行。非必填，默认 false</p>
 * @method boolean getOnlyKillPendingRuns() 获取<p>是否只终止处于准备中（Pending）状态的运行，即已获得并发、任务尚未开始下发的运行；不包含排队等待并发中的运行。非必填，默认 false。仅在未指定 WorkflowRunIds 且 KillAllRuns未指定 或为 false 时生效</p>
 * @method void setOnlyKillPendingRuns(boolean $OnlyKillPendingRuns) 设置<p>是否只终止处于准备中（Pending）状态的运行，即已获得并发、任务尚未开始下发的运行；不包含排队等待并发中的运行。非必填，默认 false。仅在未指定 WorkflowRunIds 且 KillAllRuns未指定 或为 false 时生效</p>
 */
class KillWorkflowRunRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID，可通过 ListWorkspaces 获取。必填</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>工作流ID，可通过 ListWorkflows 获取。必填</p>
     */
    public $WorkflowId;

    /**
     * @var array <p>待终止的工作流运行ID列表，可通过 ListWorkflowRuns 获取</p>
     */
    public $WorkflowRunIds;

    /**
     * @var boolean <p>是否终止该工作流下所有未进入终态的运行。非必填，默认 false</p>
     */
    public $KillAllRuns;

    /**
     * @var boolean <p>是否只终止处于准备中（Pending）状态的运行，即已获得并发、任务尚未开始下发的运行；不包含排队等待并发中的运行。非必填，默认 false。仅在未指定 WorkflowRunIds 且 KillAllRuns未指定 或为 false 时生效</p>
     */
    public $OnlyKillPendingRuns;

    /**
     * @param string $WorkspaceId <p>工作空间ID，可通过 ListWorkspaces 获取。必填</p>
     * @param string $WorkflowId <p>工作流ID，可通过 ListWorkflows 获取。必填</p>
     * @param array $WorkflowRunIds <p>待终止的工作流运行ID列表，可通过 ListWorkflowRuns 获取</p>
     * @param boolean $KillAllRuns <p>是否终止该工作流下所有未进入终态的运行。非必填，默认 false</p>
     * @param boolean $OnlyKillPendingRuns <p>是否只终止处于准备中（Pending）状态的运行，即已获得并发、任务尚未开始下发的运行；不包含排队等待并发中的运行。非必填，默认 false。仅在未指定 WorkflowRunIds 且 KillAllRuns未指定 或为 false 时生效</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("WorkflowId",$param) and $param["WorkflowId"] !== null) {
            $this->WorkflowId = $param["WorkflowId"];
        }

        if (array_key_exists("WorkflowRunIds",$param) and $param["WorkflowRunIds"] !== null) {
            $this->WorkflowRunIds = $param["WorkflowRunIds"];
        }

        if (array_key_exists("KillAllRuns",$param) and $param["KillAllRuns"] !== null) {
            $this->KillAllRuns = $param["KillAllRuns"];
        }

        if (array_key_exists("OnlyKillPendingRuns",$param) and $param["OnlyKillPendingRuns"] !== null) {
            $this->OnlyKillPendingRuns = $param["OnlyKillPendingRuns"];
        }
    }
}
