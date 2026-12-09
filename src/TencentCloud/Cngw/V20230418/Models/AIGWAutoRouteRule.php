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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI 网关 AUTO 智能路由规则
 *
 * @method string getModelServiceId() 获取<p>目标模型服务 ID，必须属于该模型 API 的 ListModelServiceId。</p>
 * @method void setModelServiceId(string $ModelServiceId) 设置<p>目标模型服务 ID，必须属于该模型 API 的 ListModelServiceId。</p>
 * @method string getIntentCode() 获取<p>内置意图代码，与 IntentId 二选一。</p><p>枚举值：</p><ul><li>Coder： 代码编写</li><li>Math： 数学计算</li><li>Translation： 翻译</li><li>Flash： 快速问答</li><li>Complex： 复杂推理</li></ul>
 * @method void setIntentCode(string $IntentCode) 设置<p>内置意图代码，与 IntentId 二选一。</p><p>枚举值：</p><ul><li>Coder： 代码编写</li><li>Math： 数学计算</li><li>Translation： 翻译</li><li>Flash： 快速问答</li><li>Complex： 复杂推理</li></ul>
 * @method string getIntentId() 获取<p>自定义意图 ID，与 IntentCode 二选一。</p>
 * @method void setIntentId(string $IntentId) 设置<p>自定义意图 ID，与 IntentCode 二选一。</p>
 * @method string getIntentName() 获取<p>意图展示名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIntentName(string $IntentName) 设置<p>意图展示名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModelServiceName() 获取<p>目标模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelServiceName(string $ModelServiceName) 设置<p>目标模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModelName() 获取<p>目标服务当前的指定模型名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelName(string $ModelName) 设置<p>目标服务当前的指定模型名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSource() 获取<p>规则来源。不传时保存 Manual。枚举值：Recommend 智能推荐，Manual 手动添加。</p>
 * @method void setSource(string $Source) 设置<p>规则来源。不传时保存 Manual。枚举值：Recommend 智能推荐，Manual 手动添加。</p>
 */
class AIGWAutoRouteRule extends AbstractModel
{
    /**
     * @var string <p>目标模型服务 ID，必须属于该模型 API 的 ListModelServiceId。</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>内置意图代码，与 IntentId 二选一。</p><p>枚举值：</p><ul><li>Coder： 代码编写</li><li>Math： 数学计算</li><li>Translation： 翻译</li><li>Flash： 快速问答</li><li>Complex： 复杂推理</li></ul>
     */
    public $IntentCode;

    /**
     * @var string <p>自定义意图 ID，与 IntentCode 二选一。</p>
     */
    public $IntentId;

    /**
     * @var string <p>意图展示名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IntentName;

    /**
     * @var string <p>目标模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelServiceName;

    /**
     * @var string <p>目标服务当前的指定模型名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelName;

    /**
     * @var string <p>规则来源。不传时保存 Manual。枚举值：Recommend 智能推荐，Manual 手动添加。</p>
     */
    public $Source;

    /**
     * @param string $ModelServiceId <p>目标模型服务 ID，必须属于该模型 API 的 ListModelServiceId。</p>
     * @param string $IntentCode <p>内置意图代码，与 IntentId 二选一。</p><p>枚举值：</p><ul><li>Coder： 代码编写</li><li>Math： 数学计算</li><li>Translation： 翻译</li><li>Flash： 快速问答</li><li>Complex： 复杂推理</li></ul>
     * @param string $IntentId <p>自定义意图 ID，与 IntentCode 二选一。</p>
     * @param string $IntentName <p>意图展示名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModelServiceName <p>目标模型服务名称。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModelName <p>目标服务当前的指定模型名。仅查询返回，保存时忽略。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Source <p>规则来源。不传时保存 Manual。枚举值：Recommend 智能推荐，Manual 手动添加。</p>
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
        if (array_key_exists("ModelServiceId",$param) and $param["ModelServiceId"] !== null) {
            $this->ModelServiceId = $param["ModelServiceId"];
        }

        if (array_key_exists("IntentCode",$param) and $param["IntentCode"] !== null) {
            $this->IntentCode = $param["IntentCode"];
        }

        if (array_key_exists("IntentId",$param) and $param["IntentId"] !== null) {
            $this->IntentId = $param["IntentId"];
        }

        if (array_key_exists("IntentName",$param) and $param["IntentName"] !== null) {
            $this->IntentName = $param["IntentName"];
        }

        if (array_key_exists("ModelServiceName",$param) and $param["ModelServiceName"] !== null) {
            $this->ModelServiceName = $param["ModelServiceName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }
    }
}
