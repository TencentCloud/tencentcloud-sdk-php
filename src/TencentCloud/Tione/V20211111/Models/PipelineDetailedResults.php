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
 * 针对当前评测集、当前评测指标的某一条数据的打分详情
 *
 * @method float getScore() 获取分数
 * @method void setScore(float $Score) 设置分数
 * @method array getPipelineItemResults() 获取裁判模型打分详情
 * @method void setPipelineItemResults(array $PipelineItemResults) 设置裁判模型打分详情
 */
class PipelineDetailedResults extends AbstractModel
{
    /**
     * @var float 分数
     */
    public $Score;

    /**
     * @var array 裁判模型打分详情
     */
    public $PipelineItemResults;

    /**
     * @param float $Score 分数
     * @param array $PipelineItemResults 裁判模型打分详情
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
        if (array_key_exists("Score",$param) and $param["Score"] !== null) {
            $this->Score = $param["Score"];
        }

        if (array_key_exists("PipelineItemResults",$param) and $param["PipelineItemResults"] !== null) {
            $this->PipelineItemResults = [];
            foreach ($param["PipelineItemResults"] as $key => $value){
                $obj = new PipelineItemResult();
                $obj->deserialize($value);
                array_push($this->PipelineItemResults, $obj);
            }
        }
    }
}
