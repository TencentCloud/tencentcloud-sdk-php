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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyShareQuota返回参数结构体
 *
 * @method integer getResult() 获取请求处理结果。取值：0（请求已被正常处理，含部分账号被剔除或部分模块写入失败），明细见 ModuleResults。
 * @method void setResult(integer $Result) 设置请求处理结果。取值：0（请求已被正常处理，含部分账号被剔除或部分模块写入失败），明细见 ModuleResults。
 * @method string getMsg() 获取请求级结果说明。全部模块写入成功时为 success；任一模块失败时为 partial failure: <模块名列表>，模块级明细见 ModuleResults。
 * @method void setMsg(string $Msg) 设置请求级结果说明。全部模块写入成功时为 success；任一模块失败时为 partial failure: <模块名列表>，模块级明细见 ModuleResults。
 * @method array getModuleResults() 获取各模块处理结果列表，顺序与请求 ModuleList 一致，最多 8 个。
 * @method void setModuleResults(array $ModuleResults) 设置各模块处理结果列表，顺序与请求 ModuleList 一致，最多 8 个。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class ModifyShareQuotaResponse extends AbstractModel
{
    /**
     * @var integer 请求处理结果。取值：0（请求已被正常处理，含部分账号被剔除或部分模块写入失败），明细见 ModuleResults。
     */
    public $Result;

    /**
     * @var string 请求级结果说明。全部模块写入成功时为 success；任一模块失败时为 partial failure: <模块名列表>，模块级明细见 ModuleResults。
     */
    public $Msg;

    /**
     * @var array 各模块处理结果列表，顺序与请求 ModuleList 一致，最多 8 个。
     */
    public $ModuleResults;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $Result 请求处理结果。取值：0（请求已被正常处理，含部分账号被剔除或部分模块写入失败），明细见 ModuleResults。
     * @param string $Msg 请求级结果说明。全部模块写入成功时为 success；任一模块失败时为 partial failure: <模块名列表>，模块级明细见 ModuleResults。
     * @param array $ModuleResults 各模块处理结果列表，顺序与请求 ModuleList 一致，最多 8 个。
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
        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }

        if (array_key_exists("Msg",$param) and $param["Msg"] !== null) {
            $this->Msg = $param["Msg"];
        }

        if (array_key_exists("ModuleResults",$param) and $param["ModuleResults"] !== null) {
            $this->ModuleResults = [];
            foreach ($param["ModuleResults"] as $key => $value){
                $obj = new ModifyShareQuotaModuleResult();
                $obj->deserialize($value);
                array_push($this->ModuleResults, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
