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
 * DescribeSkillScanUsageStat返回参数结构体
 *
 * @method integer getDeductCount() 获取总消耗次数总和
 * @method void setDeductCount(integer $DeductCount) 设置总消耗次数总和
 * @method integer getPrepaidCount() 获取预付费消耗次数总和
 * @method void setPrepaidCount(integer $PrepaidCount) 设置预付费消耗次数总和
 * @method integer getPostpaidCount() 获取后付费消耗次数总和
 * @method void setPostpaidCount(integer $PostpaidCount) 设置后付费消耗次数总和
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeSkillScanUsageStatResponse extends AbstractModel
{
    /**
     * @var integer 总消耗次数总和
     */
    public $DeductCount;

    /**
     * @var integer 预付费消耗次数总和
     */
    public $PrepaidCount;

    /**
     * @var integer 后付费消耗次数总和
     */
    public $PostpaidCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $DeductCount 总消耗次数总和
     * @param integer $PrepaidCount 预付费消耗次数总和
     * @param integer $PostpaidCount 后付费消耗次数总和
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
        if (array_key_exists("DeductCount",$param) and $param["DeductCount"] !== null) {
            $this->DeductCount = $param["DeductCount"];
        }

        if (array_key_exists("PrepaidCount",$param) and $param["PrepaidCount"] !== null) {
            $this->PrepaidCount = $param["PrepaidCount"];
        }

        if (array_key_exists("PostpaidCount",$param) and $param["PostpaidCount"] !== null) {
            $this->PostpaidCount = $param["PostpaidCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
