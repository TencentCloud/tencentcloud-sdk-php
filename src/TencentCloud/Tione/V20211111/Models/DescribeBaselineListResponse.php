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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeBaselineList返回参数结构体
 *
 * @method integer getTotalCount() 获取<p>总量</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>总量</p>
 * @method array getBaselineList() 获取<p>基线标准列表</p>
 * @method void setBaselineList(array $BaselineList) 设置<p>基线标准列表</p>
 * @method array getSupplierList() 获取<p>供应商列表</p>
 * @method void setSupplierList(array $SupplierList) 设置<p>供应商列表</p>
 * @method array getModelNameList() 获取<p>模型名称列表</p>
 * @method void setModelNameList(array $ModelNameList) 设置<p>模型名称列表</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeBaselineListResponse extends AbstractModel
{
    /**
     * @var integer <p>总量</p>
     */
    public $TotalCount;

    /**
     * @var array <p>基线标准列表</p>
     */
    public $BaselineList;

    /**
     * @var array <p>供应商列表</p>
     */
    public $SupplierList;

    /**
     * @var array <p>模型名称列表</p>
     */
    public $ModelNameList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount <p>总量</p>
     * @param array $BaselineList <p>基线标准列表</p>
     * @param array $SupplierList <p>供应商列表</p>
     * @param array $ModelNameList <p>模型名称列表</p>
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("BaselineList",$param) and $param["BaselineList"] !== null) {
            $this->BaselineList = [];
            foreach ($param["BaselineList"] as $key => $value){
                $obj = new Baseline();
                $obj->deserialize($value);
                array_push($this->BaselineList, $obj);
            }
        }

        if (array_key_exists("SupplierList",$param) and $param["SupplierList"] !== null) {
            $this->SupplierList = $param["SupplierList"];
        }

        if (array_key_exists("ModelNameList",$param) and $param["ModelNameList"] !== null) {
            $this->ModelNameList = $param["ModelNameList"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
