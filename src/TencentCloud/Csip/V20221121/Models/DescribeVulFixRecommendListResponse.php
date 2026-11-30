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
 * DescribeVulFixRecommendList返回参数结构体
 *
 * @method array getData() 获取<p>漏洞列表。首项固定为当前漏洞（IsCurrent=true），其余为推荐合并修复的漏洞</p>
 * @method void setData(array $Data) 设置<p>漏洞列表。首项固定为当前漏洞（IsCurrent=true），其余为推荐合并修复的漏洞</p>
 * @method integer getTotalCount() 获取<p>总数量，含当前漏洞</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>总数量，含当前漏洞</p>
 * @method integer getRecommendCount() 获取<p>推荐漏洞数量，不含当前漏洞</p>
 * @method void setRecommendCount(integer $RecommendCount) 设置<p>推荐漏洞数量，不含当前漏洞</p>
 * @method array getBaseComponents() 获取<p>当前漏洞在所选资产上命中的组件名称列表，用于前端展示「相同资产+相同组件」提示</p>
 * @method void setBaseComponents(array $BaseComponents) 设置<p>当前漏洞在所选资产上命中的组件名称列表，用于前端展示「相同资产+相同组件」提示</p>
 * @method array getAllVulIds() 获取<p>全量漏洞ID列表（含当前漏洞）。用于前端跨页全选后提交修复任务，避免分页导致漏选</p>
 * @method void setAllVulIds(array $AllVulIds) 设置<p>全量漏洞ID列表（含当前漏洞）。用于前端跨页全选后提交修复任务，避免分页导致漏选</p>
 * @method boolean getTruncated() 获取<p>推荐结果是否被截断。<br>true 表示所选资产数超过 500，或推荐漏洞数超过 50，本次未返回完整推荐</p>
 * @method void setTruncated(boolean $Truncated) 设置<p>推荐结果是否被截断。<br>true 表示所选资产数超过 500，或推荐漏洞数超过 50，本次未返回完整推荐</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeVulFixRecommendListResponse extends AbstractModel
{
    /**
     * @var array <p>漏洞列表。首项固定为当前漏洞（IsCurrent=true），其余为推荐合并修复的漏洞</p>
     */
    public $Data;

    /**
     * @var integer <p>总数量，含当前漏洞</p>
     */
    public $TotalCount;

    /**
     * @var integer <p>推荐漏洞数量，不含当前漏洞</p>
     */
    public $RecommendCount;

    /**
     * @var array <p>当前漏洞在所选资产上命中的组件名称列表，用于前端展示「相同资产+相同组件」提示</p>
     */
    public $BaseComponents;

    /**
     * @var array <p>全量漏洞ID列表（含当前漏洞）。用于前端跨页全选后提交修复任务，避免分页导致漏选</p>
     */
    public $AllVulIds;

    /**
     * @var boolean <p>推荐结果是否被截断。<br>true 表示所选资产数超过 500，或推荐漏洞数超过 50，本次未返回完整推荐</p>
     */
    public $Truncated;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Data <p>漏洞列表。首项固定为当前漏洞（IsCurrent=true），其余为推荐合并修复的漏洞</p>
     * @param integer $TotalCount <p>总数量，含当前漏洞</p>
     * @param integer $RecommendCount <p>推荐漏洞数量，不含当前漏洞</p>
     * @param array $BaseComponents <p>当前漏洞在所选资产上命中的组件名称列表，用于前端展示「相同资产+相同组件」提示</p>
     * @param array $AllVulIds <p>全量漏洞ID列表（含当前漏洞）。用于前端跨页全选后提交修复任务，避免分页导致漏选</p>
     * @param boolean $Truncated <p>推荐结果是否被截断。<br>true 表示所选资产数超过 500，或推荐漏洞数超过 50，本次未返回完整推荐</p>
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
        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = [];
            foreach ($param["Data"] as $key => $value){
                $obj = new VulFixRecommendItem();
                $obj->deserialize($value);
                array_push($this->Data, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("RecommendCount",$param) and $param["RecommendCount"] !== null) {
            $this->RecommendCount = $param["RecommendCount"];
        }

        if (array_key_exists("BaseComponents",$param) and $param["BaseComponents"] !== null) {
            $this->BaseComponents = $param["BaseComponents"];
        }

        if (array_key_exists("AllVulIds",$param) and $param["AllVulIds"] !== null) {
            $this->AllVulIds = $param["AllVulIds"];
        }

        if (array_key_exists("Truncated",$param) and $param["Truncated"] !== null) {
            $this->Truncated = $param["Truncated"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
