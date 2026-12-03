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
 * ScoreInfo
 *
 * @method string getPrompt() 获取评测集的提示
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPrompt(string $Prompt) 设置评测集的提示
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStandardResponse() 获取评测集的标准响应
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStandardResponse(string $StandardResponse) 设置评测集的标准响应
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getResponseScores() 获取打分
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResponseScores(array $ResponseScores) 设置打分
注意：此字段可能返回 null，表示取不到有效值。
 */
class ScoreInfo extends AbstractModel
{
    /**
     * @var string 评测集的提示
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Prompt;

    /**
     * @var string 评测集的标准响应
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StandardResponse;

    /**
     * @var array 打分
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResponseScores;

    /**
     * @param string $Prompt 评测集的提示
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StandardResponse 评测集的标准响应
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ResponseScores 打分
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("StandardResponse",$param) and $param["StandardResponse"] !== null) {
            $this->StandardResponse = $param["StandardResponse"];
        }

        if (array_key_exists("ResponseScores",$param) and $param["ResponseScores"] !== null) {
            $this->ResponseScores = [];
            foreach ($param["ResponseScores"] as $key => $value){
                $obj = new ResponseScore();
                $obj->deserialize($value);
                array_push($this->ResponseScores, $obj);
            }
        }
    }
}
