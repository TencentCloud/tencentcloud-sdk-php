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
 * 调试打分结果
 *
 * @method string getStatus() 获取当前数据集某一条数据打分状态
 * @method void setStatus(string $Status) 设置当前数据集某一条数据打分状态
 * @method PipelineDetailedResults getPipelineDetailedResults() 获取打分各节点详情
 * @method void setPipelineDetailedResults(PipelineDetailedResults $PipelineDetailedResults) 设置打分各节点详情
 * @method string getError() 获取打分失败的具体原因
 * @method void setError(string $Error) 设置打分失败的具体原因
 */
class AdjustmentJudgeResult extends AbstractModel
{
    /**
     * @var string 当前数据集某一条数据打分状态
     */
    public $Status;

    /**
     * @var PipelineDetailedResults 打分各节点详情
     */
    public $PipelineDetailedResults;

    /**
     * @var string 打分失败的具体原因
     */
    public $Error;

    /**
     * @param string $Status 当前数据集某一条数据打分状态
     * @param PipelineDetailedResults $PipelineDetailedResults 打分各节点详情
     * @param string $Error 打分失败的具体原因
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("PipelineDetailedResults",$param) and $param["PipelineDetailedResults"] !== null) {
            $this->PipelineDetailedResults = new PipelineDetailedResults();
            $this->PipelineDetailedResults->deserialize($param["PipelineDetailedResults"]);
        }

        if (array_key_exists("Error",$param) and $param["Error"] !== null) {
            $this->Error = $param["Error"];
        }
    }
}
