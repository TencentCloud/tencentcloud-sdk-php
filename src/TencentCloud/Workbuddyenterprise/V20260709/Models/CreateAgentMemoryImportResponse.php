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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAgentMemoryImport返回参数结构体
 *
 * @method string getImportId() 获取<p>导入 ID</p>
 * @method void setImportId(string $ImportId) 设置<p>导入 ID</p>
 * @method string getScope() 获取<p>回显</p>
 * @method void setScope(string $Scope) 设置<p>回显</p>
 * @method string getStatus() 获取<p>受理状态：全部段已提交为 RUNNING；只提交了一部分为 PARTIAL_FAILED；一段都没提交上为 FAILED</p>
 * @method void setStatus(string $Status) 设置<p>受理状态：全部段已提交为 RUNNING；只提交了一部分为 PARTIAL_FAILED；一段都没提交上为 FAILED</p>
 * @method integer getSegmentCount() 获取<p>切分后的总段数</p>
 * @method void setSegmentCount(integer $SegmentCount) 设置<p>切分后的总段数</p>
 * @method integer getSubmittedCount() 获取<p>已提交给平台的段数</p>
 * @method void setSubmittedCount(integer $SubmittedCount) 设置<p>已提交给平台的段数</p>
 * @method string getCreatedTime() 获取<p>创建时间（RFC3339，UTC）</p>
 * @method void setCreatedTime(string $CreatedTime) 设置<p>创建时间（RFC3339，UTC）</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateAgentMemoryImportResponse extends AbstractModel
{
    /**
     * @var string <p>导入 ID</p>
     */
    public $ImportId;

    /**
     * @var string <p>回显</p>
     */
    public $Scope;

    /**
     * @var string <p>受理状态：全部段已提交为 RUNNING；只提交了一部分为 PARTIAL_FAILED；一段都没提交上为 FAILED</p>
     */
    public $Status;

    /**
     * @var integer <p>切分后的总段数</p>
     */
    public $SegmentCount;

    /**
     * @var integer <p>已提交给平台的段数</p>
     */
    public $SubmittedCount;

    /**
     * @var string <p>创建时间（RFC3339，UTC）</p>
     */
    public $CreatedTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ImportId <p>导入 ID</p>
     * @param string $Scope <p>回显</p>
     * @param string $Status <p>受理状态：全部段已提交为 RUNNING；只提交了一部分为 PARTIAL_FAILED；一段都没提交上为 FAILED</p>
     * @param integer $SegmentCount <p>切分后的总段数</p>
     * @param integer $SubmittedCount <p>已提交给平台的段数</p>
     * @param string $CreatedTime <p>创建时间（RFC3339，UTC）</p>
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
        if (array_key_exists("ImportId",$param) and $param["ImportId"] !== null) {
            $this->ImportId = $param["ImportId"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = $param["Scope"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("SegmentCount",$param) and $param["SegmentCount"] !== null) {
            $this->SegmentCount = $param["SegmentCount"];
        }

        if (array_key_exists("SubmittedCount",$param) and $param["SubmittedCount"] !== null) {
            $this->SubmittedCount = $param["SubmittedCount"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
