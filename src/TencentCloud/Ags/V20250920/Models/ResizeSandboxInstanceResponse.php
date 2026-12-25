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
 * ResizeSandboxInstance返回参数结构体
 *
 * @method string getResizeTaskId() 获取<p>变配任务 ID。返回该 ID 表示请求已受理。将其作为 TaskId 传给 DescribeAsyncTask 可查询执行结果。</p>
 * @method void setResizeTaskId(string $ResizeTaskId) 设置<p>变配任务 ID。返回该 ID 表示请求已受理。将其作为 TaskId 传给 DescribeAsyncTask 可查询执行结果。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ResizeSandboxInstanceResponse extends AbstractModel
{
    /**
     * @var string <p>变配任务 ID。返回该 ID 表示请求已受理。将其作为 TaskId 传给 DescribeAsyncTask 可查询执行结果。</p>
     */
    public $ResizeTaskId;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ResizeTaskId <p>变配任务 ID。返回该 ID 表示请求已受理。将其作为 TaskId 传给 DescribeAsyncTask 可查询执行结果。</p>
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
        if (array_key_exists("ResizeTaskId",$param) and $param["ResizeTaskId"] !== null) {
            $this->ResizeTaskId = $param["ResizeTaskId"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
