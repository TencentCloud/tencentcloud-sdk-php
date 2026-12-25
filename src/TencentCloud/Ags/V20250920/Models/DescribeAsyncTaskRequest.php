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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAsyncTask请求参数结构体
 *
 * @method string getTaskId() 获取<p>异步任务 ID。查询变配结果时，传入 ResizeSandboxInstance 返回的 ResizeTaskId。未传入时须同时指定 TaskType 和 ResourceId。</p>
 * @method void setTaskId(string $TaskId) 设置<p>异步任务 ID。查询变配结果时，传入 ResizeSandboxInstance 返回的 ResizeTaskId。未传入时须同时指定 TaskType 和 ResourceId。</p>
 * @method string getTaskType() 获取<p>异步任务类型。沙箱实例变配使用 SANDBOX_INSTANCE_RESIZE。按实例查询时须同时指定 ResourceId。</p>
 * @method void setTaskType(string $TaskType) 设置<p>异步任务类型。沙箱实例变配使用 SANDBOX_INSTANCE_RESIZE。按实例查询时须同时指定 ResourceId。</p>
 * @method string getResourceId() 获取<p>任务关联的资源 ID。查询沙箱实例变配任务时填写实例 ID，并指定 TaskType。未指定 TaskId 时返回该实例最近一次变配任务。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>任务关联的资源 ID。查询沙箱实例变配任务时填写实例 ID，并指定 TaskType。未指定 TaskId 时返回该实例最近一次变配任务。</p>
 */
class DescribeAsyncTaskRequest extends AbstractModel
{
    /**
     * @var string <p>异步任务 ID。查询变配结果时，传入 ResizeSandboxInstance 返回的 ResizeTaskId。未传入时须同时指定 TaskType 和 ResourceId。</p>
     */
    public $TaskId;

    /**
     * @var string <p>异步任务类型。沙箱实例变配使用 SANDBOX_INSTANCE_RESIZE。按实例查询时须同时指定 ResourceId。</p>
     */
    public $TaskType;

    /**
     * @var string <p>任务关联的资源 ID。查询沙箱实例变配任务时填写实例 ID，并指定 TaskType。未指定 TaskId 时返回该实例最近一次变配任务。</p>
     */
    public $ResourceId;

    /**
     * @param string $TaskId <p>异步任务 ID。查询变配结果时，传入 ResizeSandboxInstance 返回的 ResizeTaskId。未传入时须同时指定 TaskType 和 ResourceId。</p>
     * @param string $TaskType <p>异步任务类型。沙箱实例变配使用 SANDBOX_INSTANCE_RESIZE。按实例查询时须同时指定 ResourceId。</p>
     * @param string $ResourceId <p>任务关联的资源 ID。查询沙箱实例变配任务时填写实例 ID，并指定 TaskType。未指定 TaskId 时返回该实例最近一次变配任务。</p>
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskType",$param) and $param["TaskType"] !== null) {
            $this->TaskType = $param["TaskType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
