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
namespace TencentCloud\Tcss\V20201101\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeComplianceAssetPolicyItemList请求参数结构体
 *
 * @method integer getCustomerAssetId() 获取<p>客户资产的ID。</p>
 * @method void setCustomerAssetId(integer $CustomerAssetId) 设置<p>客户资产的ID。</p>
 * @method integer getOffset() 获取<p>起始偏移量，默认为0。</p>
 * @method void setOffset(integer $Offset) 设置<p>起始偏移量，默认为0。</p>
 * @method integer getLimit() 获取<p>要获取的数据量，默认为10，最大为100。</p>
 * @method void setLimit(integer $Limit) 设置<p>要获取的数据量，默认为10，最大为100。</p>
 * @method array getFilters() 获取<p>过滤器列表。Name字段支持<br>RiskLevel， AppId</p>
 * @method void setFilters(array $Filters) 设置<p>过滤器列表。Name字段支持<br>RiskLevel， AppId</p>
 * @method string getAssetType() 获取<p>资产类型 <li>ASSET_CONTAINER Docker容器</li> <li>ASSET_IMAGE Docker镜像</li> <li>ASSET_HOST Docker主机</li> <li>ASSET_K8S Kubernetes</li> <li>ASSET_CONTAINERD Containerd主机</li> <li>ASSET_CONTAINERD_CONTAINER Containerd容器</li></p>
 * @method void setAssetType(string $AssetType) 设置<p>资产类型 <li>ASSET_CONTAINER Docker容器</li> <li>ASSET_IMAGE Docker镜像</li> <li>ASSET_HOST Docker主机</li> <li>ASSET_K8S Kubernetes</li> <li>ASSET_CONTAINERD Containerd主机</li> <li>ASSET_CONTAINERD_CONTAINER Containerd容器</li></p>
 */
class DescribeComplianceAssetPolicyItemListRequest extends AbstractModel
{
    /**
     * @var integer <p>客户资产的ID。</p>
     */
    public $CustomerAssetId;

    /**
     * @var integer <p>起始偏移量，默认为0。</p>
     */
    public $Offset;

    /**
     * @var integer <p>要获取的数据量，默认为10，最大为100。</p>
     */
    public $Limit;

    /**
     * @var array <p>过滤器列表。Name字段支持<br>RiskLevel， AppId</p>
     */
    public $Filters;

    /**
     * @var string <p>资产类型 <li>ASSET_CONTAINER Docker容器</li> <li>ASSET_IMAGE Docker镜像</li> <li>ASSET_HOST Docker主机</li> <li>ASSET_K8S Kubernetes</li> <li>ASSET_CONTAINERD Containerd主机</li> <li>ASSET_CONTAINERD_CONTAINER Containerd容器</li></p>
     */
    public $AssetType;

    /**
     * @param integer $CustomerAssetId <p>客户资产的ID。</p>
     * @param integer $Offset <p>起始偏移量，默认为0。</p>
     * @param integer $Limit <p>要获取的数据量，默认为10，最大为100。</p>
     * @param array $Filters <p>过滤器列表。Name字段支持<br>RiskLevel， AppId</p>
     * @param string $AssetType <p>资产类型 <li>ASSET_CONTAINER Docker容器</li> <li>ASSET_IMAGE Docker镜像</li> <li>ASSET_HOST Docker主机</li> <li>ASSET_K8S Kubernetes</li> <li>ASSET_CONTAINERD Containerd主机</li> <li>ASSET_CONTAINERD_CONTAINER Containerd容器</li></p>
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
        if (array_key_exists("CustomerAssetId",$param) and $param["CustomerAssetId"] !== null) {
            $this->CustomerAssetId = $param["CustomerAssetId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new ComplianceFilters();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }
    }
}
