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
 * GetQueryRun请求参数结构体
 *
 * @method string getExecutionId() 获取<p>子查询执行ID（对应底层 JobExecutionId），必填。来源：ListQueryRuns 接口返回的 ExecutionId</p>
 * @method void setExecutionId(string $ExecutionId) 设置<p>子查询执行ID（对应底层 JobExecutionId），必填。来源：ListQueryRuns 接口返回的 ExecutionId</p>
 * @method string getRunId() 获取<p>运行记录ID（对应底层 JobId），必填。来源：ListQueryRuns 接口返回的 RunId</p>
 * @method void setRunId(string $RunId) 设置<p>运行记录ID（对应底层 JobId），必填。来源：ListQueryRuns 接口返回的 RunId</p>
 * @method string getWorkspaceId() 获取<p>工作空间ID，必填</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID，必填</p>
 */
class GetQueryRunRequest extends AbstractModel
{
    /**
     * @var string <p>子查询执行ID（对应底层 JobExecutionId），必填。来源：ListQueryRuns 接口返回的 ExecutionId</p>
     */
    public $ExecutionId;

    /**
     * @var string <p>运行记录ID（对应底层 JobId），必填。来源：ListQueryRuns 接口返回的 RunId</p>
     */
    public $RunId;

    /**
     * @var string <p>工作空间ID，必填</p>
     */
    public $WorkspaceId;

    /**
     * @param string $ExecutionId <p>子查询执行ID（对应底层 JobExecutionId），必填。来源：ListQueryRuns 接口返回的 ExecutionId</p>
     * @param string $RunId <p>运行记录ID（对应底层 JobId），必填。来源：ListQueryRuns 接口返回的 RunId</p>
     * @param string $WorkspaceId <p>工作空间ID，必填</p>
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
        if (array_key_exists("ExecutionId",$param) and $param["ExecutionId"] !== null) {
            $this->ExecutionId = $param["ExecutionId"];
        }

        if (array_key_exists("RunId",$param) and $param["RunId"] !== null) {
            $this->RunId = $param["RunId"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }
    }
}
