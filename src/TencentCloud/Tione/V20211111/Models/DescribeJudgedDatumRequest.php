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
 * DescribeJudgedDatum请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getTaskId() 获取<p>任务ID</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务ID</p>
 * @method integer getDatasetIndex() 获取<p>评测集索引，从1开始</p>
 * @method void setDatasetIndex(integer $DatasetIndex) 设置<p>评测集索引，从1开始</p>
 * @method array getFilters() 获取<p>Name: Status     // - ALL:全部     // - FAILED:失败     // - SUCCEEDED:成功</p>
 * @method void setFilters(array $Filters) 设置<p>Name: Status     // - ALL:全部     // - FAILED:失败     // - SUCCEEDED:成功</p>
 * @method integer getOffset() 获取<p>第几条（由于是offset故从0开始）</p>
 * @method void setOffset(integer $Offset) 设置<p>第几条（由于是offset故从0开始）</p>
 * @method MetricScoreRange getMetricScoreRangeFilter() 获取<p>评测指标分数范围筛选条件</p>
 * @method void setMetricScoreRangeFilter(MetricScoreRange $MetricScoreRangeFilter) 设置<p>评测指标分数范围筛选条件</p>
 */
class DescribeJudgedDatumRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string <p>任务ID</p>
     */
    public $TaskId;

    /**
     * @var integer <p>评测集索引，从1开始</p>
     */
    public $DatasetIndex;

    /**
     * @var array <p>Name: Status     // - ALL:全部     // - FAILED:失败     // - SUCCEEDED:成功</p>
     */
    public $Filters;

    /**
     * @var integer <p>第几条（由于是offset故从0开始）</p>
     */
    public $Offset;

    /**
     * @var MetricScoreRange <p>评测指标分数范围筛选条件</p>
     */
    public $MetricScoreRangeFilter;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $TaskId <p>任务ID</p>
     * @param integer $DatasetIndex <p>评测集索引，从1开始</p>
     * @param array $Filters <p>Name: Status     // - ALL:全部     // - FAILED:失败     // - SUCCEEDED:成功</p>
     * @param integer $Offset <p>第几条（由于是offset故从0开始）</p>
     * @param MetricScoreRange $MetricScoreRangeFilter <p>评测指标分数范围筛选条件</p>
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

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("DatasetIndex",$param) and $param["DatasetIndex"] !== null) {
            $this->DatasetIndex = $param["DatasetIndex"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("MetricScoreRangeFilter",$param) and $param["MetricScoreRangeFilter"] !== null) {
            $this->MetricScoreRangeFilter = new MetricScoreRange();
            $this->MetricScoreRangeFilter->deserialize($param["MetricScoreRangeFilter"]);
        }
    }
}
