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
namespace TencentCloud\Ess\V20201111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 用户计费使用情况详情
 *
 * @method string getFlowId() 获取<p>合同流程ID，为32位字符串。<br>可登录腾讯电子签控制台，在 &quot;合同&quot;-&gt;&quot;合同中心&quot; 中查看某个合同的FlowId(在页面中展示为合同ID)。</p>
 * @method void setFlowId(string $FlowId) 设置<p>合同流程ID，为32位字符串。<br>可登录腾讯电子签控制台，在 &quot;合同&quot;-&gt;&quot;合同中心&quot; 中查看某个合同的FlowId(在页面中展示为合同ID)。</p>
 * @method string getOperatorName() 获取<p>合同经办人名称<br>如果有多个经办人用分号隔开。</p>
 * @method void setOperatorName(string $OperatorName) 设置<p>合同经办人名称<br>如果有多个经办人用分号隔开。</p>
 * @method string getCreateOrganizationName() 获取<p>发起方组织机构名称</p>
 * @method void setCreateOrganizationName(string $CreateOrganizationName) 设置<p>发起方组织机构名称</p>
 * @method string getFlowName() 获取<p>合同流程的名称。</p>
 * @method void setFlowName(string $FlowName) 设置<p>合同流程的名称。</p>
 * @method integer getStatus() 获取<p>当前合同状态,如下是状态码对应的状态。</p><ul><li>**0**: 还没有发起</li><li>**1**: 等待签署</li><li>**2**: 部分签署 </li><li>**3**: 拒签</li><li>**4**: 已签署 </li><li>**5**: 已过期 </li><li>**6**: 已撤销 </li><li>**7**: 还没有预发起</li><li>**8**: 等待填写</li><li>**9**: 部分填写 </li><li>**10**: 拒签</li><li>**11**: 已解除</li></ul>
 * @method void setStatus(integer $Status) 设置<p>当前合同状态,如下是状态码对应的状态。</p><ul><li>**0**: 还没有发起</li><li>**1**: 等待签署</li><li>**2**: 部分签署 </li><li>**3**: 拒签</li><li>**4**: 已签署 </li><li>**5**: 已过期 </li><li>**6**: 已撤销 </li><li>**7**: 还没有预发起</li><li>**8**: 等待填写</li><li>**9**: 部分填写 </li><li>**10**: 拒签</li><li>**11**: 已解除</li></ul>
 * @method string getQuotaType() 获取<p>查询的套餐类型<br>对应关系如下:</p><ul><li>**CloudEnterprise**: 企业版合同</li><li>**SingleSignature**: 单方签章</li><li>**NoAuthSign**: 形式签</li><li>**AutoSign**: 单据处方自动签</li><li>**CloudProve**: 签署报告</li><li>**VerificationReport**: 公证处核验报告</li><li>**CloudOnlineSign**: 腾讯会议在线签约</li><li>**ChannelWeCard**: 微工卡</li><li>**ZhiXinChain**: 区块链存证服务</li><li>**SignFlow**: 合同套餐</li><li>**SignFace**: 签署意愿（人脸识别）</li><li>**SignSMS**: 签署意愿（短信）</li><li>**FlowNotify**: 短信通知</li><li>**VideoSign**: 视频签署</li><li>**AuthShuangLu**: 人脸视频双录</li><li>**AuthShuangLuHyV1**: 视频双录V1</li><li>**AuthShuangLuHyV2**: 视频双录V2</li><li>**SignPassword**: 签署意愿（密码）</li><li>**PersonalEssAuth**: 签署人实名（腾讯电子签认证）</li><li>**PersonalEssAuthFace**: 个人认证（人脸识别）</li><li>**PersonalEssAuthFaceHyV1**: 人脸核验V1</li><li>**PersonalEssAuthFaceHyV2**: 人脸核验V2</li><li>**PersonalEssAuthOperator**: 个人认证（运营商三要素）</li><li>**PersonalThirdAuth**: 签署人实名（信任第三方认证）</li><li>**OrgEssAuth**: 签署企业实名</li><li>**AuthService**: 企业工商信息查询</li><li>**AIComparison**: 智能合同对比</li><li>**AIExtraction**: 智能合同提取</li><li>**AIReview**: 智能风险审查</li><li>**FlowPreview**: 合同预览</li><li>**FlowCancel**: 合同撤销</li><li>**ChannelAccount**: 子客企业账号</li></ul>
 * @method void setQuotaType(string $QuotaType) 设置<p>查询的套餐类型<br>对应关系如下:</p><ul><li>**CloudEnterprise**: 企业版合同</li><li>**SingleSignature**: 单方签章</li><li>**NoAuthSign**: 形式签</li><li>**AutoSign**: 单据处方自动签</li><li>**CloudProve**: 签署报告</li><li>**VerificationReport**: 公证处核验报告</li><li>**CloudOnlineSign**: 腾讯会议在线签约</li><li>**ChannelWeCard**: 微工卡</li><li>**ZhiXinChain**: 区块链存证服务</li><li>**SignFlow**: 合同套餐</li><li>**SignFace**: 签署意愿（人脸识别）</li><li>**SignSMS**: 签署意愿（短信）</li><li>**FlowNotify**: 短信通知</li><li>**VideoSign**: 视频签署</li><li>**AuthShuangLu**: 人脸视频双录</li><li>**AuthShuangLuHyV1**: 视频双录V1</li><li>**AuthShuangLuHyV2**: 视频双录V2</li><li>**SignPassword**: 签署意愿（密码）</li><li>**PersonalEssAuth**: 签署人实名（腾讯电子签认证）</li><li>**PersonalEssAuthFace**: 个人认证（人脸识别）</li><li>**PersonalEssAuthFaceHyV1**: 人脸核验V1</li><li>**PersonalEssAuthFaceHyV2**: 人脸核验V2</li><li>**PersonalEssAuthOperator**: 个人认证（运营商三要素）</li><li>**PersonalThirdAuth**: 签署人实名（信任第三方认证）</li><li>**OrgEssAuth**: 签署企业实名</li><li>**AuthService**: 企业工商信息查询</li><li>**AIComparison**: 智能合同对比</li><li>**AIExtraction**: 智能合同提取</li><li>**AIReview**: 智能风险审查</li><li>**FlowPreview**: 合同预览</li><li>**FlowCancel**: 合同撤销</li><li>**ChannelAccount**: 子客企业账号</li></ul>
 * @method integer getUseCount() 获取<p>合同使用量<br>注: <code>如果消耗类型是撤销返还，此值为负值代表返还的合同数量</code></p>
 * @method void setUseCount(integer $UseCount) 设置<p>合同使用量<br>注: <code>如果消耗类型是撤销返还，此值为负值代表返还的合同数量</code></p>
 * @method integer getCostTime() 获取<p>消耗的时间戳，格式为Unix标准时间戳（秒）。</p>
 * @method void setCostTime(integer $CostTime) 设置<p>消耗的时间戳，格式为Unix标准时间戳（秒）。</p>
 * @method string getQuotaName() 获取<p>消耗的套餐名称</p>
 * @method void setQuotaName(string $QuotaName) 设置<p>消耗的套餐名称</p>
 * @method integer getCostType() 获取<p>消耗类型<br><strong>1</strong>.扣费<br><strong>2</strong>.撤销返还</p>
 * @method void setCostType(integer $CostType) 设置<p>消耗类型<br><strong>1</strong>.扣费<br><strong>2</strong>.撤销返还</p>
 * @method string getRemark() 获取<p>备注</p>
 * @method void setRemark(string $Remark) 设置<p>备注</p>
 */
class BillUsageDetail extends AbstractModel
{
    /**
     * @var string <p>合同流程ID，为32位字符串。<br>可登录腾讯电子签控制台，在 &quot;合同&quot;-&gt;&quot;合同中心&quot; 中查看某个合同的FlowId(在页面中展示为合同ID)。</p>
     */
    public $FlowId;

    /**
     * @var string <p>合同经办人名称<br>如果有多个经办人用分号隔开。</p>
     */
    public $OperatorName;

    /**
     * @var string <p>发起方组织机构名称</p>
     */
    public $CreateOrganizationName;

    /**
     * @var string <p>合同流程的名称。</p>
     */
    public $FlowName;

    /**
     * @var integer <p>当前合同状态,如下是状态码对应的状态。</p><ul><li>**0**: 还没有发起</li><li>**1**: 等待签署</li><li>**2**: 部分签署 </li><li>**3**: 拒签</li><li>**4**: 已签署 </li><li>**5**: 已过期 </li><li>**6**: 已撤销 </li><li>**7**: 还没有预发起</li><li>**8**: 等待填写</li><li>**9**: 部分填写 </li><li>**10**: 拒签</li><li>**11**: 已解除</li></ul>
     */
    public $Status;

    /**
     * @var string <p>查询的套餐类型<br>对应关系如下:</p><ul><li>**CloudEnterprise**: 企业版合同</li><li>**SingleSignature**: 单方签章</li><li>**NoAuthSign**: 形式签</li><li>**AutoSign**: 单据处方自动签</li><li>**CloudProve**: 签署报告</li><li>**VerificationReport**: 公证处核验报告</li><li>**CloudOnlineSign**: 腾讯会议在线签约</li><li>**ChannelWeCard**: 微工卡</li><li>**ZhiXinChain**: 区块链存证服务</li><li>**SignFlow**: 合同套餐</li><li>**SignFace**: 签署意愿（人脸识别）</li><li>**SignSMS**: 签署意愿（短信）</li><li>**FlowNotify**: 短信通知</li><li>**VideoSign**: 视频签署</li><li>**AuthShuangLu**: 人脸视频双录</li><li>**AuthShuangLuHyV1**: 视频双录V1</li><li>**AuthShuangLuHyV2**: 视频双录V2</li><li>**SignPassword**: 签署意愿（密码）</li><li>**PersonalEssAuth**: 签署人实名（腾讯电子签认证）</li><li>**PersonalEssAuthFace**: 个人认证（人脸识别）</li><li>**PersonalEssAuthFaceHyV1**: 人脸核验V1</li><li>**PersonalEssAuthFaceHyV2**: 人脸核验V2</li><li>**PersonalEssAuthOperator**: 个人认证（运营商三要素）</li><li>**PersonalThirdAuth**: 签署人实名（信任第三方认证）</li><li>**OrgEssAuth**: 签署企业实名</li><li>**AuthService**: 企业工商信息查询</li><li>**AIComparison**: 智能合同对比</li><li>**AIExtraction**: 智能合同提取</li><li>**AIReview**: 智能风险审查</li><li>**FlowPreview**: 合同预览</li><li>**FlowCancel**: 合同撤销</li><li>**ChannelAccount**: 子客企业账号</li></ul>
     */
    public $QuotaType;

    /**
     * @var integer <p>合同使用量<br>注: <code>如果消耗类型是撤销返还，此值为负值代表返还的合同数量</code></p>
     */
    public $UseCount;

    /**
     * @var integer <p>消耗的时间戳，格式为Unix标准时间戳（秒）。</p>
     */
    public $CostTime;

    /**
     * @var string <p>消耗的套餐名称</p>
     */
    public $QuotaName;

    /**
     * @var integer <p>消耗类型<br><strong>1</strong>.扣费<br><strong>2</strong>.撤销返还</p>
     */
    public $CostType;

    /**
     * @var string <p>备注</p>
     */
    public $Remark;

    /**
     * @param string $FlowId <p>合同流程ID，为32位字符串。<br>可登录腾讯电子签控制台，在 &quot;合同&quot;-&gt;&quot;合同中心&quot; 中查看某个合同的FlowId(在页面中展示为合同ID)。</p>
     * @param string $OperatorName <p>合同经办人名称<br>如果有多个经办人用分号隔开。</p>
     * @param string $CreateOrganizationName <p>发起方组织机构名称</p>
     * @param string $FlowName <p>合同流程的名称。</p>
     * @param integer $Status <p>当前合同状态,如下是状态码对应的状态。</p><ul><li>**0**: 还没有发起</li><li>**1**: 等待签署</li><li>**2**: 部分签署 </li><li>**3**: 拒签</li><li>**4**: 已签署 </li><li>**5**: 已过期 </li><li>**6**: 已撤销 </li><li>**7**: 还没有预发起</li><li>**8**: 等待填写</li><li>**9**: 部分填写 </li><li>**10**: 拒签</li><li>**11**: 已解除</li></ul>
     * @param string $QuotaType <p>查询的套餐类型<br>对应关系如下:</p><ul><li>**CloudEnterprise**: 企业版合同</li><li>**SingleSignature**: 单方签章</li><li>**NoAuthSign**: 形式签</li><li>**AutoSign**: 单据处方自动签</li><li>**CloudProve**: 签署报告</li><li>**VerificationReport**: 公证处核验报告</li><li>**CloudOnlineSign**: 腾讯会议在线签约</li><li>**ChannelWeCard**: 微工卡</li><li>**ZhiXinChain**: 区块链存证服务</li><li>**SignFlow**: 合同套餐</li><li>**SignFace**: 签署意愿（人脸识别）</li><li>**SignSMS**: 签署意愿（短信）</li><li>**FlowNotify**: 短信通知</li><li>**VideoSign**: 视频签署</li><li>**AuthShuangLu**: 人脸视频双录</li><li>**AuthShuangLuHyV1**: 视频双录V1</li><li>**AuthShuangLuHyV2**: 视频双录V2</li><li>**SignPassword**: 签署意愿（密码）</li><li>**PersonalEssAuth**: 签署人实名（腾讯电子签认证）</li><li>**PersonalEssAuthFace**: 个人认证（人脸识别）</li><li>**PersonalEssAuthFaceHyV1**: 人脸核验V1</li><li>**PersonalEssAuthFaceHyV2**: 人脸核验V2</li><li>**PersonalEssAuthOperator**: 个人认证（运营商三要素）</li><li>**PersonalThirdAuth**: 签署人实名（信任第三方认证）</li><li>**OrgEssAuth**: 签署企业实名</li><li>**AuthService**: 企业工商信息查询</li><li>**AIComparison**: 智能合同对比</li><li>**AIExtraction**: 智能合同提取</li><li>**AIReview**: 智能风险审查</li><li>**FlowPreview**: 合同预览</li><li>**FlowCancel**: 合同撤销</li><li>**ChannelAccount**: 子客企业账号</li></ul>
     * @param integer $UseCount <p>合同使用量<br>注: <code>如果消耗类型是撤销返还，此值为负值代表返还的合同数量</code></p>
     * @param integer $CostTime <p>消耗的时间戳，格式为Unix标准时间戳（秒）。</p>
     * @param string $QuotaName <p>消耗的套餐名称</p>
     * @param integer $CostType <p>消耗类型<br><strong>1</strong>.扣费<br><strong>2</strong>.撤销返还</p>
     * @param string $Remark <p>备注</p>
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
        if (array_key_exists("FlowId",$param) and $param["FlowId"] !== null) {
            $this->FlowId = $param["FlowId"];
        }

        if (array_key_exists("OperatorName",$param) and $param["OperatorName"] !== null) {
            $this->OperatorName = $param["OperatorName"];
        }

        if (array_key_exists("CreateOrganizationName",$param) and $param["CreateOrganizationName"] !== null) {
            $this->CreateOrganizationName = $param["CreateOrganizationName"];
        }

        if (array_key_exists("FlowName",$param) and $param["FlowName"] !== null) {
            $this->FlowName = $param["FlowName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("QuotaType",$param) and $param["QuotaType"] !== null) {
            $this->QuotaType = $param["QuotaType"];
        }

        if (array_key_exists("UseCount",$param) and $param["UseCount"] !== null) {
            $this->UseCount = $param["UseCount"];
        }

        if (array_key_exists("CostTime",$param) and $param["CostTime"] !== null) {
            $this->CostTime = $param["CostTime"];
        }

        if (array_key_exists("QuotaName",$param) and $param["QuotaName"] !== null) {
            $this->QuotaName = $param["QuotaName"];
        }

        if (array_key_exists("CostType",$param) and $param["CostType"] !== null) {
            $this->CostType = $param["CostType"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }
    }
}
