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
 * ModifyPerformanceEvaluation请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method PerformanceEvaluation getPerformanceEvaluation() 获取<p>压测配置</p>
 * @method void setPerformanceEvaluation(PerformanceEvaluation $PerformanceEvaluation) 设置<p>压测配置</p>
 * @method PerformanceEvaluation getModificationField() 获取<p>接口修改内容</p>
 * @method void setModificationField(PerformanceEvaluation $ModificationField) 设置<p>接口修改内容</p>
 */
class ModifyPerformanceEvaluationRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var PerformanceEvaluation <p>压测配置</p>
     */
    public $PerformanceEvaluation;

    /**
     * @var PerformanceEvaluation <p>接口修改内容</p>
     */
    public $ModificationField;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param PerformanceEvaluation $PerformanceEvaluation <p>压测配置</p>
     * @param PerformanceEvaluation $ModificationField <p>接口修改内容</p>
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

        if (array_key_exists("PerformanceEvaluation",$param) and $param["PerformanceEvaluation"] !== null) {
            $this->PerformanceEvaluation = new PerformanceEvaluation();
            $this->PerformanceEvaluation->deserialize($param["PerformanceEvaluation"]);
        }

        if (array_key_exists("ModificationField",$param) and $param["ModificationField"] !== null) {
            $this->ModificationField = new PerformanceEvaluation();
            $this->ModificationField->deserialize($param["ModificationField"]);
        }
    }
}
