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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeNodeDataDisks请求参数结构体
 *
 * @method string getInstanceId() 获取<p>EMR集群实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>EMR集群实例ID</p>
 * @method array getCvmInstanceIds() 获取<p>节点CVM实例Id列表</p>
 * @method void setCvmInstanceIds(array $CvmInstanceIds) 设置<p>节点CVM实例Id列表</p>
 * @method array getFilters() 获取<p>查询云盘的过滤条件</p>
 * @method void setFilters(array $Filters) 设置<p>查询云盘的过滤条件</p>
 * @method string getInnerSearch() 获取<p>模糊搜索</p>
 * @method void setInnerSearch(string $InnerSearch) 设置<p>模糊搜索</p>
 * @method integer getLimit() 获取<p>每页返回数量，默认值为100，最大值为100。</p>
 * @method void setLimit(integer $Limit) 设置<p>每页返回数量，默认值为100，最大值为100。</p>
 * @method integer getOffset() 获取<p>数据偏移值</p>
 * @method void setOffset(integer $Offset) 设置<p>数据偏移值</p>
 * @method string getScene() 获取<p>场景值：<br>ModifyDiskExtraPerformance ：调整数据盘额外性能</p>
 * @method void setScene(string $Scene) 设置<p>场景值：<br>ModifyDiskExtraPerformance ：调整数据盘额外性能</p>
 */
class DescribeNodeDataDisksRequest extends AbstractModel
{
    /**
     * @var string <p>EMR集群实例ID</p>
     */
    public $InstanceId;

    /**
     * @var array <p>节点CVM实例Id列表</p>
     */
    public $CvmInstanceIds;

    /**
     * @var array <p>查询云盘的过滤条件</p>
     */
    public $Filters;

    /**
     * @var string <p>模糊搜索</p>
     */
    public $InnerSearch;

    /**
     * @var integer <p>每页返回数量，默认值为100，最大值为100。</p>
     */
    public $Limit;

    /**
     * @var integer <p>数据偏移值</p>
     */
    public $Offset;

    /**
     * @var string <p>场景值：<br>ModifyDiskExtraPerformance ：调整数据盘额外性能</p>
     */
    public $Scene;

    /**
     * @param string $InstanceId <p>EMR集群实例ID</p>
     * @param array $CvmInstanceIds <p>节点CVM实例Id列表</p>
     * @param array $Filters <p>查询云盘的过滤条件</p>
     * @param string $InnerSearch <p>模糊搜索</p>
     * @param integer $Limit <p>每页返回数量，默认值为100，最大值为100。</p>
     * @param integer $Offset <p>数据偏移值</p>
     * @param string $Scene <p>场景值：<br>ModifyDiskExtraPerformance ：调整数据盘额外性能</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("CvmInstanceIds",$param) and $param["CvmInstanceIds"] !== null) {
            $this->CvmInstanceIds = $param["CvmInstanceIds"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filters();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("InnerSearch",$param) and $param["InnerSearch"] !== null) {
            $this->InnerSearch = $param["InnerSearch"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Scene",$param) and $param["Scene"] !== null) {
            $this->Scene = $param["Scene"];
        }
    }
}
