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
 * DescribeAsyncTask返回参数结构体
 *
 * @method string getTaskStatus() 获取<p>任务状态。NOT_FOUND 表示未找到匹配任务，PROCESSING 表示处理中，SUCCEEDED 表示成功，FAILED 表示失败。失败时可查看 AsyncTask.Error。</p>
 * @method void setTaskStatus(string $TaskStatus) 设置<p>任务状态。NOT_FOUND 表示未找到匹配任务，PROCESSING 表示处理中，SUCCEEDED 表示成功，FAILED 表示失败。失败时可查看 AsyncTask.Error。</p>
 * @method AsyncTask getAsyncTask() 获取<p>匹配的异步任务信息。TaskStatus 为 NOT_FOUND 时不返回此字段。</p>
 * @method void setAsyncTask(AsyncTask $AsyncTask) 设置<p>匹配的异步任务信息。TaskStatus 为 NOT_FOUND 时不返回此字段。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAsyncTaskResponse extends AbstractModel
{
    /**
     * @var string <p>任务状态。NOT_FOUND 表示未找到匹配任务，PROCESSING 表示处理中，SUCCEEDED 表示成功，FAILED 表示失败。失败时可查看 AsyncTask.Error。</p>
     */
    public $TaskStatus;

    /**
     * @var AsyncTask <p>匹配的异步任务信息。TaskStatus 为 NOT_FOUND 时不返回此字段。</p>
     */
    public $AsyncTask;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $TaskStatus <p>任务状态。NOT_FOUND 表示未找到匹配任务，PROCESSING 表示处理中，SUCCEEDED 表示成功，FAILED 表示失败。失败时可查看 AsyncTask.Error。</p>
     * @param AsyncTask $AsyncTask <p>匹配的异步任务信息。TaskStatus 为 NOT_FOUND 时不返回此字段。</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("AsyncTask",$param) and $param["AsyncTask"] !== null) {
            $this->AsyncTask = new AsyncTask();
            $this->AsyncTask->deserialize($param["AsyncTask"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
