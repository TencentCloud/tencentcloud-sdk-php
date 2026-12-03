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
 * DescribeObjectiveEvaluationReuseCandidates请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method array getFilters() 获取TaskId 永远表示精确 execution id；复用候选查询不使用 TaskId/MainTaskId 作为筛选条件 Filter.Name: Status DatasetName ModelName Mode 复用候选按 execution × model × dataset 维度匹配，且按逻辑任务聚合统计 TotalTaskCount
 * @method void setFilters(array $Filters) 设置TaskId 永远表示精确 execution id；复用候选查询不使用 TaskId/MainTaskId 作为筛选条件 Filter.Name: Status DatasetName ModelName Mode 复用候选按 execution × model × dataset 维度匹配，且按逻辑任务聚合统计 TotalTaskCount
 * @method array getTagFilters() 获取标签过滤条件
 * @method void setTagFilters(array $TagFilters) 设置标签过滤条件
 * @method integer getOffset() 获取分页偏移量
 * @method void setOffset(integer $Offset) 设置分页偏移量
 * @method integer getLimit() 获取分页大小
 * @method void setLimit(integer $Limit) 设置分页大小
 */
class DescribeObjectiveEvaluationReuseCandidatesRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var array TaskId 永远表示精确 execution id；复用候选查询不使用 TaskId/MainTaskId 作为筛选条件 Filter.Name: Status DatasetName ModelName Mode 复用候选按 execution × model × dataset 维度匹配，且按逻辑任务聚合统计 TotalTaskCount
     */
    public $Filters;

    /**
     * @var array 标签过滤条件
     */
    public $TagFilters;

    /**
     * @var integer 分页偏移量
     */
    public $Offset;

    /**
     * @var integer 分页大小
     */
    public $Limit;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param array $Filters TaskId 永远表示精确 execution id；复用候选查询不使用 TaskId/MainTaskId 作为筛选条件 Filter.Name: Status DatasetName ModelName Mode 复用候选按 execution × model × dataset 维度匹配，且按逻辑任务聚合统计 TotalTaskCount
     * @param array $TagFilters 标签过滤条件
     * @param integer $Offset 分页偏移量
     * @param integer $Limit 分页大小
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("TagFilters",$param) and $param["TagFilters"] !== null) {
            $this->TagFilters = [];
            foreach ($param["TagFilters"] as $key => $value){
                $obj = new TagFilter();
                $obj->deserialize($value);
                array_push($this->TagFilters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
