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
 * DescribeLogAnalysisAccessOrganization返回参数结构体
 *
 * @method array getLogAccessList() 获取<p>当前页的集团成员日志接入配置。没有符合条件的成员时为空数组</p>
 * @method void setLogAccessList(array $LogAccessList) 设置<p>当前页的集团成员日志接入配置。没有符合条件的成员时为空数组</p>
 * @method integer getTotalCount() 获取<p>符合条件的成员总数，不受分页影响</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>符合条件的成员总数，不受分页影响</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisAccessOrganizationResponse extends AbstractModel
{
    /**
     * @var array <p>当前页的集团成员日志接入配置。没有符合条件的成员时为空数组</p>
     */
    public $LogAccessList;

    /**
     * @var integer <p>符合条件的成员总数，不受分页影响</p>
     */
    public $TotalCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $LogAccessList <p>当前页的集团成员日志接入配置。没有符合条件的成员时为空数组</p>
     * @param integer $TotalCount <p>符合条件的成员总数，不受分页影响</p>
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
        if (array_key_exists("LogAccessList",$param) and $param["LogAccessList"] !== null) {
            $this->LogAccessList = [];
            foreach ($param["LogAccessList"] as $key => $value){
                $obj = new OrganizationUserLogAccess();
                $obj->deserialize($value);
                array_push($this->LogAccessList, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
