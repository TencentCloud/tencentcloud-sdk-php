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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 文档检索配置
 *
 * @method float getConfidence() 获取置信度阈值
 * @method void setConfidence(float $Confidence) 设置置信度阈值
 * @method boolean getEnabled() 获取是否启用
 * @method void setEnabled(boolean $Enabled) 设置是否启用
 * @method integer getTopN() 获取返回前 N 条
 * @method void setTopN(integer $TopN) 设置返回前 N 条
 */
class DocRetrievalConfig extends AbstractModel
{
    /**
     * @var float 置信度阈值
     */
    public $Confidence;

    /**
     * @var boolean 是否启用
     */
    public $Enabled;

    /**
     * @var integer 返回前 N 条
     */
    public $TopN;

    /**
     * @param float $Confidence 置信度阈值
     * @param boolean $Enabled 是否启用
     * @param integer $TopN 返回前 N 条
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
        if (array_key_exists("Confidence",$param) and $param["Confidence"] !== null) {
            $this->Confidence = $param["Confidence"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("TopN",$param) and $param["TopN"] !== null) {
            $this->TopN = $param["TopN"];
        }
    }
}
