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
 * DescribeJudgedDatum返回参数结构体
 *
 * @method string getType() 获取<p>数据类型</p><ul><li>BUILT_IN_OBJDS: 内置客观评测集：返回BuiltInEvaluationDatasetItem字段</li><li>USER: 用户评测集：返回Data字段</li></ul>
 * @method void setType(string $Type) 设置<p>数据类型</p><ul><li>BUILT_IN_OBJDS: 内置客观评测集：返回BuiltInEvaluationDatasetItem字段</li><li>USER: 用户评测集：返回Data字段</li></ul>
 * @method string getData() 获取<p>在框1的“数据预览”里，按需求展示成：role为user的列表元素<br><pre><code>    [role:user] 1+1=?    [role:user] 1+2=?</code></pre></p><p>在框2里，展示每个字段，并且messages不做过滤，格式类似框1</p>
 * @method void setData(string $Data) 设置<p>在框1的“数据预览”里，按需求展示成：role为user的列表元素<br><pre><code>    [role:user] 1+1=?    [role:user] 1+2=?</code></pre></p><p>在框2里，展示每个字段，并且messages不做过滤，格式类似框1</p>
 * @method BuiltInEvaluationDatasetItem getBuiltInEvaluationDatasetItem() 获取<p>内置评测集数据</p>
 * @method void setBuiltInEvaluationDatasetItem(BuiltInEvaluationDatasetItem $BuiltInEvaluationDatasetItem) 设置<p>内置评测集数据</p>
 * @method integer getTotalCount() 获取<p>本数据集最多包含多少条数据（后续传入的 DatumIndex 需要小于等于该值）</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>本数据集最多包含多少条数据（后续传入的 DatumIndex 需要小于等于该值）</p>
 * @method integer getFailedCount() 获取<p>失败条数</p>
 * @method void setFailedCount(integer $FailedCount) 设置<p>失败条数</p>
 * @method integer getDatumIndex() 获取<p>该条数据实际为第几条数据，用于进一步请求打分详情</p>
 * @method void setDatumIndex(integer $DatumIndex) 设置<p>该条数据实际为第几条数据，用于进一步请求打分详情</p>
 * @method array getMetricScoreRangeList() 获取<p>评测指标分数范围筛选条件</p>
 * @method void setMetricScoreRangeList(array $MetricScoreRangeList) 设置<p>评测指标分数范围筛选条件</p>
 * @method integer getFilteredTotalCount() 获取<p>分数范围过滤后的数据总数</p>
 * @method void setFilteredTotalCount(integer $FilteredTotalCount) 设置<p>分数范围过滤后的数据总数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeJudgedDatumResponse extends AbstractModel
{
    /**
     * @var string <p>数据类型</p><ul><li>BUILT_IN_OBJDS: 内置客观评测集：返回BuiltInEvaluationDatasetItem字段</li><li>USER: 用户评测集：返回Data字段</li></ul>
     */
    public $Type;

    /**
     * @var string <p>在框1的“数据预览”里，按需求展示成：role为user的列表元素<br><pre><code>    [role:user] 1+1=?    [role:user] 1+2=?</code></pre></p><p>在框2里，展示每个字段，并且messages不做过滤，格式类似框1</p>
     */
    public $Data;

    /**
     * @var BuiltInEvaluationDatasetItem <p>内置评测集数据</p>
     */
    public $BuiltInEvaluationDatasetItem;

    /**
     * @var integer <p>本数据集最多包含多少条数据（后续传入的 DatumIndex 需要小于等于该值）</p>
     */
    public $TotalCount;

    /**
     * @var integer <p>失败条数</p>
     */
    public $FailedCount;

    /**
     * @var integer <p>该条数据实际为第几条数据，用于进一步请求打分详情</p>
     */
    public $DatumIndex;

    /**
     * @var array <p>评测指标分数范围筛选条件</p>
     */
    public $MetricScoreRangeList;

    /**
     * @var integer <p>分数范围过滤后的数据总数</p>
     */
    public $FilteredTotalCount;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Type <p>数据类型</p><ul><li>BUILT_IN_OBJDS: 内置客观评测集：返回BuiltInEvaluationDatasetItem字段</li><li>USER: 用户评测集：返回Data字段</li></ul>
     * @param string $Data <p>在框1的“数据预览”里，按需求展示成：role为user的列表元素<br><pre><code>    [role:user] 1+1=?    [role:user] 1+2=?</code></pre></p><p>在框2里，展示每个字段，并且messages不做过滤，格式类似框1</p>
     * @param BuiltInEvaluationDatasetItem $BuiltInEvaluationDatasetItem <p>内置评测集数据</p>
     * @param integer $TotalCount <p>本数据集最多包含多少条数据（后续传入的 DatumIndex 需要小于等于该值）</p>
     * @param integer $FailedCount <p>失败条数</p>
     * @param integer $DatumIndex <p>该条数据实际为第几条数据，用于进一步请求打分详情</p>
     * @param array $MetricScoreRangeList <p>评测指标分数范围筛选条件</p>
     * @param integer $FilteredTotalCount <p>分数范围过滤后的数据总数</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("BuiltInEvaluationDatasetItem",$param) and $param["BuiltInEvaluationDatasetItem"] !== null) {
            $this->BuiltInEvaluationDatasetItem = new BuiltInEvaluationDatasetItem();
            $this->BuiltInEvaluationDatasetItem->deserialize($param["BuiltInEvaluationDatasetItem"]);
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("FailedCount",$param) and $param["FailedCount"] !== null) {
            $this->FailedCount = $param["FailedCount"];
        }

        if (array_key_exists("DatumIndex",$param) and $param["DatumIndex"] !== null) {
            $this->DatumIndex = $param["DatumIndex"];
        }

        if (array_key_exists("MetricScoreRangeList",$param) and $param["MetricScoreRangeList"] !== null) {
            $this->MetricScoreRangeList = [];
            foreach ($param["MetricScoreRangeList"] as $key => $value){
                $obj = new MetricScoreRange();
                $obj->deserialize($value);
                array_push($this->MetricScoreRangeList, $obj);
            }
        }

        if (array_key_exists("FilteredTotalCount",$param) and $param["FilteredTotalCount"] !== null) {
            $this->FilteredTotalCount = $param["FilteredTotalCount"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
