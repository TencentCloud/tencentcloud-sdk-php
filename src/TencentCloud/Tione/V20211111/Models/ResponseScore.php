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
 * ResponseScore
 *
 * @method string getKey() 获取model 1
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setKey(string $Key) 设置model 1
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResponse() 获取回答
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResponse(string $Response) 设置回答
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsScored() 获取是否打分
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsScored(boolean $IsScored) 设置是否打分
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getScore() 获取打分
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScore(float $Score) 设置打分
注意：此字段可能返回 null，表示取不到有效值。
 */
class ResponseScore extends AbstractModel
{
    /**
     * @var string model 1
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Key;

    /**
     * @var string 回答
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Response;

    /**
     * @var boolean 是否打分
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsScored;

    /**
     * @var float 打分
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Score;

    /**
     * @param string $Key model 1
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Response 回答
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsScored 是否打分
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Score 打分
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Response",$param) and $param["Response"] !== null) {
            $this->Response = $param["Response"];
        }

        if (array_key_exists("IsScored",$param) and $param["IsScored"] !== null) {
            $this->IsScored = $param["IsScored"];
        }

        if (array_key_exists("Score",$param) and $param["Score"] !== null) {
            $this->Score = $param["Score"];
        }
    }
}
