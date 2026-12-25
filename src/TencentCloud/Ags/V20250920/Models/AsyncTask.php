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
 * 异步任务
 *
 * @method string getTaskId() 获取<p>异步任务 ID。变配任务的 ID 由 ResizeSandboxInstance 接口返回。</p>
 * @method void setTaskId(string $TaskId) 设置<p>异步任务 ID。变配任务的 ID 由 ResizeSandboxInstance 接口返回。</p>
 * @method string getTaskType() 获取<p>异步任务类型。SANDBOX_INSTANCE_RESIZE 表示沙箱实例变配。</p>
 * @method void setTaskType(string $TaskType) 设置<p>异步任务类型。SANDBOX_INSTANCE_RESIZE 表示沙箱实例变配。</p>
 * @method string getResourceId() 获取<p>任务关联的资源 ID。变配任务中为沙箱实例 ID。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>任务关联的资源 ID。变配任务中为沙箱实例 ID。</p>
 * @method string getCreateTime() 获取<p>任务创建时间，采用 RFC 3339 格式，使用 UTC 时间。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>任务创建时间，采用 RFC 3339 格式，使用 UTC 时间。</p>
 * @method string getFinishTime() 获取<p>任务结束时间，采用 RFC 3339 格式，使用 UTC 时间。任务尚未结束时不返回。</p>
 * @method void setFinishTime(string $FinishTime) 设置<p>任务结束时间，采用 RFC 3339 格式，使用 UTC 时间。任务尚未结束时不返回。</p>
 * @method AsyncTaskError getError() 获取<p>任务失败时返回的错误码和错误描述。</p>
 * @method void setError(AsyncTaskError $Error) 设置<p>任务失败时返回的错误码和错误描述。</p>
 * @method AsyncTaskDetails getDetails() 获取<p>与任务类型对应的执行详情。沙箱实例变配任务可查看 Resize 字段。</p>
 * @method void setDetails(AsyncTaskDetails $Details) 设置<p>与任务类型对应的执行详情。沙箱实例变配任务可查看 Resize 字段。</p>
 */
class AsyncTask extends AbstractModel
{
    /**
     * @var string <p>异步任务 ID。变配任务的 ID 由 ResizeSandboxInstance 接口返回。</p>
     */
    public $TaskId;

    /**
     * @var string <p>异步任务类型。SANDBOX_INSTANCE_RESIZE 表示沙箱实例变配。</p>
     */
    public $TaskType;

    /**
     * @var string <p>任务关联的资源 ID。变配任务中为沙箱实例 ID。</p>
     */
    public $ResourceId;

    /**
     * @var string <p>任务创建时间，采用 RFC 3339 格式，使用 UTC 时间。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>任务结束时间，采用 RFC 3339 格式，使用 UTC 时间。任务尚未结束时不返回。</p>
     */
    public $FinishTime;

    /**
     * @var AsyncTaskError <p>任务失败时返回的错误码和错误描述。</p>
     */
    public $Error;

    /**
     * @var AsyncTaskDetails <p>与任务类型对应的执行详情。沙箱实例变配任务可查看 Resize 字段。</p>
     */
    public $Details;

    /**
     * @param string $TaskId <p>异步任务 ID。变配任务的 ID 由 ResizeSandboxInstance 接口返回。</p>
     * @param string $TaskType <p>异步任务类型。SANDBOX_INSTANCE_RESIZE 表示沙箱实例变配。</p>
     * @param string $ResourceId <p>任务关联的资源 ID。变配任务中为沙箱实例 ID。</p>
     * @param string $CreateTime <p>任务创建时间，采用 RFC 3339 格式，使用 UTC 时间。</p>
     * @param string $FinishTime <p>任务结束时间，采用 RFC 3339 格式，使用 UTC 时间。任务尚未结束时不返回。</p>
     * @param AsyncTaskError $Error <p>任务失败时返回的错误码和错误描述。</p>
     * @param AsyncTaskDetails $Details <p>与任务类型对应的执行详情。沙箱实例变配任务可查看 Resize 字段。</p>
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

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("FinishTime",$param) and $param["FinishTime"] !== null) {
            $this->FinishTime = $param["FinishTime"];
        }

        if (array_key_exists("Error",$param) and $param["Error"] !== null) {
            $this->Error = new AsyncTaskError();
            $this->Error->deserialize($param["Error"]);
        }

        if (array_key_exists("Details",$param) and $param["Details"] !== null) {
            $this->Details = new AsyncTaskDetails();
            $this->Details->deserialize($param["Details"]);
        }
    }
}
