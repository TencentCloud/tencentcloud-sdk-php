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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 意图路由分层配置对象。
 *
 * @method array getModels() 获取<p>该分层下的模型显示名称列表。</p><p>至少包含一个模型，模型名称必须是已关联到该模型路由实例的模型。同一分层内不允许重复模型名称。</p>
 * @method void setModels(array $Models) 设置<p>该分层下的模型显示名称列表。</p><p>至少包含一个模型，模型名称必须是已关联到该模型路由实例的模型。同一分层内不允许重复模型名称。</p>
 * @method string getTierName() 获取<p>Tier 标识。</p>
 * @method void setTierName(string $TierName) 设置<p>Tier 标识。</p>
 * @method string getTierDescription() 获取<p>该 tier 的语义描述，作为 Jev 分类的依据。语义路由的非 default tier 必填；default tier 禁止传；</p>
 * @method void setTierDescription(string $TierDescription) 设置<p>该 tier 的语义描述，作为 Jev 分类的依据。语义路由的非 default tier 必填；default tier 禁止传；</p>
 */
class TierItem extends AbstractModel
{
    /**
     * @var array <p>该分层下的模型显示名称列表。</p><p>至少包含一个模型，模型名称必须是已关联到该模型路由实例的模型。同一分层内不允许重复模型名称。</p>
     */
    public $Models;

    /**
     * @var string <p>Tier 标识。</p>
     */
    public $TierName;

    /**
     * @var string <p>该 tier 的语义描述，作为 Jev 分类的依据。语义路由的非 default tier 必填；default tier 禁止传；</p>
     */
    public $TierDescription;

    /**
     * @param array $Models <p>该分层下的模型显示名称列表。</p><p>至少包含一个模型，模型名称必须是已关联到该模型路由实例的模型。同一分层内不允许重复模型名称。</p>
     * @param string $TierName <p>Tier 标识。</p>
     * @param string $TierDescription <p>该 tier 的语义描述，作为 Jev 分类的依据。语义路由的非 default tier 必填；default tier 禁止传；</p>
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
        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = $param["Models"];
        }

        if (array_key_exists("TierName",$param) and $param["TierName"] !== null) {
            $this->TierName = $param["TierName"];
        }

        if (array_key_exists("TierDescription",$param) and $param["TierDescription"] !== null) {
            $this->TierDescription = $param["TierDescription"];
        }
    }
}
