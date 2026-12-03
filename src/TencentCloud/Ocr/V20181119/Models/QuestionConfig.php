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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 题目信息输出配置
 *
 * @method boolean getKnowledgePoints() 获取是否输出每道题的知识点。默认为 false。
 * @method void setKnowledgePoints(boolean $KnowledgePoints) 设置是否输出每道题的知识点。默认为 false。
 * @method boolean getTrueAnswer() 获取是否输出每道题的正确答案。默认为 false。
 * @method void setTrueAnswer(boolean $TrueAnswer) 设置是否输出每道题的正确答案。默认为 false。
 * @method boolean getStepCorrection() 获取是否启用步骤级批改。默认为 false。
 * @method void setStepCorrection(boolean $StepCorrection) 设置是否启用步骤级批改。默认为 false。
 * @method boolean getOutputSubQuestionsAndCoords() 获取是否输出子题题干与子题插图坐标。默认为 false。
 * @method void setOutputSubQuestionsAndCoords(boolean $OutputSubQuestionsAndCoords) 设置是否输出子题题干与子题插图坐标。默认为 false。
 * @method boolean getDisableAnswerAnalysis() 获取是否关闭答案解析输出。默认为 false。
 * @method void setDisableAnswerAnalysis(boolean $DisableAnswerAnalysis) 设置是否关闭答案解析输出。默认为 false。
 * @method boolean getUseCoordAssist() 获取是否启用坐标精调。默认为 false。
 * @method void setUseCoordAssist(boolean $UseCoordAssist) 设置是否启用坐标精调。默认为 false。
 */
class QuestionConfig extends AbstractModel
{
    /**
     * @var boolean 是否输出每道题的知识点。默认为 false。
     */
    public $KnowledgePoints;

    /**
     * @var boolean 是否输出每道题的正确答案。默认为 false。
     */
    public $TrueAnswer;

    /**
     * @var boolean 是否启用步骤级批改。默认为 false。
     */
    public $StepCorrection;

    /**
     * @var boolean 是否输出子题题干与子题插图坐标。默认为 false。
     */
    public $OutputSubQuestionsAndCoords;

    /**
     * @var boolean 是否关闭答案解析输出。默认为 false。
     */
    public $DisableAnswerAnalysis;

    /**
     * @var boolean 是否启用坐标精调。默认为 false。
     */
    public $UseCoordAssist;

    /**
     * @param boolean $KnowledgePoints 是否输出每道题的知识点。默认为 false。
     * @param boolean $TrueAnswer 是否输出每道题的正确答案。默认为 false。
     * @param boolean $StepCorrection 是否启用步骤级批改。默认为 false。
     * @param boolean $OutputSubQuestionsAndCoords 是否输出子题题干与子题插图坐标。默认为 false。
     * @param boolean $DisableAnswerAnalysis 是否关闭答案解析输出。默认为 false。
     * @param boolean $UseCoordAssist 是否启用坐标精调。默认为 false。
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
        if (array_key_exists("KnowledgePoints",$param) and $param["KnowledgePoints"] !== null) {
            $this->KnowledgePoints = $param["KnowledgePoints"];
        }

        if (array_key_exists("TrueAnswer",$param) and $param["TrueAnswer"] !== null) {
            $this->TrueAnswer = $param["TrueAnswer"];
        }

        if (array_key_exists("StepCorrection",$param) and $param["StepCorrection"] !== null) {
            $this->StepCorrection = $param["StepCorrection"];
        }

        if (array_key_exists("OutputSubQuestionsAndCoords",$param) and $param["OutputSubQuestionsAndCoords"] !== null) {
            $this->OutputSubQuestionsAndCoords = $param["OutputSubQuestionsAndCoords"];
        }

        if (array_key_exists("DisableAnswerAnalysis",$param) and $param["DisableAnswerAnalysis"] !== null) {
            $this->DisableAnswerAnalysis = $param["DisableAnswerAnalysis"];
        }

        if (array_key_exists("UseCoordAssist",$param) and $param["UseCoordAssist"] !== null) {
            $this->UseCoordAssist = $param["UseCoordAssist"];
        }
    }
}
