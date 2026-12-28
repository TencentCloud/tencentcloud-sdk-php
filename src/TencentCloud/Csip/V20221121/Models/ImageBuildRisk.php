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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 镜像构建指令风险
 *
 * @method integer getId() 获取<p>镜像Id</p>
 * @method void setId(integer $Id) 设置<p>镜像Id</p>
 * @method integer getRuleId() 获取<p>规则Id</p>
 * @method void setRuleId(integer $RuleId) 设置<p>规则Id</p>
 * @method string getRuleName() 获取<p>规则名</p>
 * @method void setRuleName(string $RuleName) 设置<p>规则名</p>
 * @method string getDescription() 获取<p>规则描述</p>
 * @method void setDescription(string $Description) 设置<p>规则描述</p>
 * @method string getInstruction() 获取<p>指令内容</p>
 * @method void setInstruction(string $Instruction) 设置<p>指令内容</p>
 * @method integer getImageId() 获取<p>镜像id</p>
 * @method void setImageId(integer $ImageId) 设置<p>镜像id</p>
 * @method string getLayerId() 获取<p>镜像层Id</p>
 * @method void setLayerId(string $LayerId) 设置<p>镜像层Id</p>
 * @method integer getLayerIndex() 获取<p>镜像层序号</p>
 * @method void setLayerIndex(integer $LayerIndex) 设置<p>镜像层序号</p>
 * @method string getLevel() 获取<p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
 * @method void setLevel(string $Level) 设置<p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
 * @method integer getAffectedRegistryImageCount() 获取<p>影响仓库镜像数</p>
 * @method void setAffectedRegistryImageCount(integer $AffectedRegistryImageCount) 设置<p>影响仓库镜像数</p>
 * @method integer getAffectedCICDImageCount() 获取<p>影响CICD镜像数</p>
 * @method void setAffectedCICDImageCount(integer $AffectedCICDImageCount) 设置<p>影响CICD镜像数</p>
 * @method string getFirstFoundTime() 获取<p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setFirstFoundTime(string $FirstFoundTime) 设置<p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getLatestFoundTime() 获取<p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestFoundTime(string $LatestFoundTime) 设置<p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getOwnerAccountName() 获取<p>所属账号名</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) 设置<p>所属账号名</p>
 * @method integer getOwnerAppId() 获取<p>所属账号appid</p>
 * @method void setOwnerAppId(integer $OwnerAppId) 设置<p>所属账号appid</p>
 * @method string getOwnerUin() 获取<p>所属账号uin</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>所属账号uin</p>
 */
class ImageBuildRisk extends AbstractModel
{
    /**
     * @var integer <p>镜像Id</p>
     */
    public $Id;

    /**
     * @var integer <p>规则Id</p>
     */
    public $RuleId;

    /**
     * @var string <p>规则名</p>
     */
    public $RuleName;

    /**
     * @var string <p>规则描述</p>
     */
    public $Description;

    /**
     * @var string <p>指令内容</p>
     */
    public $Instruction;

    /**
     * @var integer <p>镜像id</p>
     */
    public $ImageId;

    /**
     * @var string <p>镜像层Id</p>
     */
    public $LayerId;

    /**
     * @var integer <p>镜像层序号</p>
     */
    public $LayerIndex;

    /**
     * @var string <p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
     */
    public $Level;

    /**
     * @var integer <p>影响仓库镜像数</p>
     */
    public $AffectedRegistryImageCount;

    /**
     * @var integer <p>影响CICD镜像数</p>
     */
    public $AffectedCICDImageCount;

    /**
     * @var string <p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $FirstFoundTime;

    /**
     * @var string <p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestFoundTime;

    /**
     * @var string <p>所属账号名</p>
     */
    public $OwnerAccountName;

    /**
     * @var integer <p>所属账号appid</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>所属账号uin</p>
     */
    public $OwnerUin;

    /**
     * @param integer $Id <p>镜像Id</p>
     * @param integer $RuleId <p>规则Id</p>
     * @param string $RuleName <p>规则名</p>
     * @param string $Description <p>规则描述</p>
     * @param string $Instruction <p>指令内容</p>
     * @param integer $ImageId <p>镜像id</p>
     * @param string $LayerId <p>镜像层Id</p>
     * @param integer $LayerIndex <p>镜像层序号</p>
     * @param string $Level <p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
     * @param integer $AffectedRegistryImageCount <p>影响仓库镜像数</p>
     * @param integer $AffectedCICDImageCount <p>影响CICD镜像数</p>
     * @param string $FirstFoundTime <p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $LatestFoundTime <p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $OwnerAccountName <p>所属账号名</p>
     * @param integer $OwnerAppId <p>所属账号appid</p>
     * @param string $OwnerUin <p>所属账号uin</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Instruction",$param) and $param["Instruction"] !== null) {
            $this->Instruction = $param["Instruction"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("LayerId",$param) and $param["LayerId"] !== null) {
            $this->LayerId = $param["LayerId"];
        }

        if (array_key_exists("LayerIndex",$param) and $param["LayerIndex"] !== null) {
            $this->LayerIndex = $param["LayerIndex"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("AffectedRegistryImageCount",$param) and $param["AffectedRegistryImageCount"] !== null) {
            $this->AffectedRegistryImageCount = $param["AffectedRegistryImageCount"];
        }

        if (array_key_exists("AffectedCICDImageCount",$param) and $param["AffectedCICDImageCount"] !== null) {
            $this->AffectedCICDImageCount = $param["AffectedCICDImageCount"];
        }

        if (array_key_exists("FirstFoundTime",$param) and $param["FirstFoundTime"] !== null) {
            $this->FirstFoundTime = $param["FirstFoundTime"];
        }

        if (array_key_exists("LatestFoundTime",$param) and $param["LatestFoundTime"] !== null) {
            $this->LatestFoundTime = $param["LatestFoundTime"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }
    }
}
