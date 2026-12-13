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
namespace TencentCloud\Captcha\V20190722\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 拦截策略返回信息
 *
 * @method string getUserId() 获取<p>账号 ID。对应输入参数： AccountType 是 1 时，对应 QQ 的 OpenID。<br>AccountType 是 2 时，对应微信的 OpenID/UnionID。<br>AccountType 是 4 时，对应手机号。<br>AccountType 是 8 时，对应 imei、idfa、imeiMD5 或者 idfaMD5。<br>AccountType 是 0 时，对应账号信息。<br>AccountType 是 10004 时，对应手机号的 MD5。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method void setUserId(string $UserId) 设置<p>账号 ID。对应输入参数： AccountType 是 1 时，对应 QQ 的 OpenID。<br>AccountType 是 2 时，对应微信的 OpenID/UnionID。<br>AccountType 是 4 时，对应手机号。<br>AccountType 是 8 时，对应 imei、idfa、imeiMD5 或者 idfaMD5。<br>AccountType 是 0 时，对应账号信息。<br>AccountType 是 10004 时，对应手机号的 MD5。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method integer getPostTime() 获取<p>操作时间戳，单位秒（对应输入参数）。</p>
 * @method void setPostTime(integer $PostTime) 设置<p>操作时间戳，单位秒（对应输入参数）。</p>
 * @method string getAssociateAccount() 获取<p>对应输入参数，AccountType 是 QQ 或微信开放账号时，用于标识 QQ 或微信用户登录 后关联业务自身的账号 ID。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method void setAssociateAccount(string $AssociateAccount) 设置<p>对应输入参数，AccountType 是 QQ 或微信开放账号时，用于标识 QQ 或微信用户登录 后关联业务自身的账号 ID。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
 * @method string getUserIp() 获取<p>业务详情</p>
 * @method void setUserIp(string $UserIp) 设置<p>业务详情</p>
 * @method string getRiskLevel() 获取<p>风险值 pass : 无恶意<br>review：需要人工审核<br>reject：拒绝，高风险恶意</p>
 * @method void setRiskLevel(string $RiskLevel) 设置<p>风险值 pass : 无恶意<br>review：需要人工审核<br>reject：拒绝，高风险恶意</p>
 * @method array getRiskType() 获取<p>风险类型，请查看下面详细说明<br>账号风险<br>        账号信用低    1    账号近期存在因恶意被处罚历史，网络低活跃，被举报等因素<br>    疑似 低活跃账号    11    账号活跃度与正常用户有差异<br>    垃圾账号    2    疑似批量注册小号，近期存在严重违规或大量举报<br>    疑似小号    21    账号有疑似线上养号，小号等行为<br>    疑似 违规账号    22    账号曾有违规行为、曾被举报过、曾因违规被处罚过等<br>    无效账号    3    送检账号参数无法成功解析，请检查微信 openid 是否有<br>    黑名单    4    该账号在业务侧有过拉黑记录<br>    白名单     5    业务自行有添加过白名单记录<br>行为风险<br>        批量操作    101    存在 ip/设备/环境等因素的聚集性异常<br>    疑似 IP 属性聚集     1011    出现 IP 聚集<br>    疑似 设备属性聚集     1012    出现设备聚集<br>    自动机     103    疑似自动机批量请求<br>    微信登录态无效     104    检查 wxtoken 参数，是否已经失效<br>环境风险<br>        环境异常     201    操作 ip/设备/环境存在异常。当前 ip 为非常用 ip 或恶意 ip 段<br>    疑似 非常用IP请求     2011    当前请求 IP 非该账号常用 IP<br>    疑似 IP 异常     2012    使用 idc 机房 ip 或 使用代理 ip 或 使用恶意 ip<br>    非公网有效 ip     205    传进来的 IP 地址为内网 ip 地址或者 ip 保留地</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRiskType(array $RiskType) 设置<p>风险类型，请查看下面详细说明<br>账号风险<br>        账号信用低    1    账号近期存在因恶意被处罚历史，网络低活跃，被举报等因素<br>    疑似 低活跃账号    11    账号活跃度与正常用户有差异<br>    垃圾账号    2    疑似批量注册小号，近期存在严重违规或大量举报<br>    疑似小号    21    账号有疑似线上养号，小号等行为<br>    疑似 违规账号    22    账号曾有违规行为、曾被举报过、曾因违规被处罚过等<br>    无效账号    3    送检账号参数无法成功解析，请检查微信 openid 是否有<br>    黑名单    4    该账号在业务侧有过拉黑记录<br>    白名单     5    业务自行有添加过白名单记录<br>行为风险<br>        批量操作    101    存在 ip/设备/环境等因素的聚集性异常<br>    疑似 IP 属性聚集     1011    出现 IP 聚集<br>    疑似 设备属性聚集     1012    出现设备聚集<br>    自动机     103    疑似自动机批量请求<br>    微信登录态无效     104    检查 wxtoken 参数，是否已经失效<br>环境风险<br>        环境异常     201    操作 ip/设备/环境存在异常。当前 ip 为非常用 ip 或恶意 ip 段<br>    疑似 非常用IP请求     2011    当前请求 IP 非该账号常用 IP<br>    疑似 IP 异常     2012    使用 idc 机房 ip 或 使用代理 ip 或 使用恶意 ip<br>    非公网有效 ip     205    传进来的 IP 地址为内网 ip 地址或者 ip 保留地</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class OutputManageMarketingRiskValue extends AbstractModel
{
    /**
     * @var string <p>账号 ID。对应输入参数： AccountType 是 1 时，对应 QQ 的 OpenID。<br>AccountType 是 2 时，对应微信的 OpenID/UnionID。<br>AccountType 是 4 时，对应手机号。<br>AccountType 是 8 时，对应 imei、idfa、imeiMD5 或者 idfaMD5。<br>AccountType 是 0 时，对应账号信息。<br>AccountType 是 10004 时，对应手机号的 MD5。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     */
    public $UserId;

    /**
     * @var integer <p>操作时间戳，单位秒（对应输入参数）。</p>
     */
    public $PostTime;

    /**
     * @var string <p>对应输入参数，AccountType 是 QQ 或微信开放账号时，用于标识 QQ 或微信用户登录 后关联业务自身的账号 ID。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     */
    public $AssociateAccount;

    /**
     * @var string <p>业务详情</p>
     */
    public $UserIp;

    /**
     * @var string <p>风险值 pass : 无恶意<br>review：需要人工审核<br>reject：拒绝，高风险恶意</p>
     */
    public $RiskLevel;

    /**
     * @var array <p>风险类型，请查看下面详细说明<br>账号风险<br>        账号信用低    1    账号近期存在因恶意被处罚历史，网络低活跃，被举报等因素<br>    疑似 低活跃账号    11    账号活跃度与正常用户有差异<br>    垃圾账号    2    疑似批量注册小号，近期存在严重违规或大量举报<br>    疑似小号    21    账号有疑似线上养号，小号等行为<br>    疑似 违规账号    22    账号曾有违规行为、曾被举报过、曾因违规被处罚过等<br>    无效账号    3    送检账号参数无法成功解析，请检查微信 openid 是否有<br>    黑名单    4    该账号在业务侧有过拉黑记录<br>    白名单     5    业务自行有添加过白名单记录<br>行为风险<br>        批量操作    101    存在 ip/设备/环境等因素的聚集性异常<br>    疑似 IP 属性聚集     1011    出现 IP 聚集<br>    疑似 设备属性聚集     1012    出现设备聚集<br>    自动机     103    疑似自动机批量请求<br>    微信登录态无效     104    检查 wxtoken 参数，是否已经失效<br>环境风险<br>        环境异常     201    操作 ip/设备/环境存在异常。当前 ip 为非常用 ip 或恶意 ip 段<br>    疑似 非常用IP请求     2011    当前请求 IP 非该账号常用 IP<br>    疑似 IP 异常     2012    使用 idc 机房 ip 或 使用代理 ip 或 使用恶意 ip<br>    非公网有效 ip     205    传进来的 IP 地址为内网 ip 地址或者 ip 保留地</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RiskType;

    /**
     * @param string $UserId <p>账号 ID。对应输入参数： AccountType 是 1 时，对应 QQ 的 OpenID。<br>AccountType 是 2 时，对应微信的 OpenID/UnionID。<br>AccountType 是 4 时，对应手机号。<br>AccountType 是 8 时，对应 imei、idfa、imeiMD5 或者 idfaMD5。<br>AccountType 是 0 时，对应账号信息。<br>AccountType 是 10004 时，对应手机号的 MD5。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     * @param integer $PostTime <p>操作时间戳，单位秒（对应输入参数）。</p>
     * @param string $AssociateAccount <p>对应输入参数，AccountType 是 QQ 或微信开放账号时，用于标识 QQ 或微信用户登录 后关联业务自身的账号 ID。<br>注意：此字段可能返回 null，表示取不到有效值。</p>
     * @param string $UserIp <p>业务详情</p>
     * @param string $RiskLevel <p>风险值 pass : 无恶意<br>review：需要人工审核<br>reject：拒绝，高风险恶意</p>
     * @param array $RiskType <p>风险类型，请查看下面详细说明<br>账号风险<br>        账号信用低    1    账号近期存在因恶意被处罚历史，网络低活跃，被举报等因素<br>    疑似 低活跃账号    11    账号活跃度与正常用户有差异<br>    垃圾账号    2    疑似批量注册小号，近期存在严重违规或大量举报<br>    疑似小号    21    账号有疑似线上养号，小号等行为<br>    疑似 违规账号    22    账号曾有违规行为、曾被举报过、曾因违规被处罚过等<br>    无效账号    3    送检账号参数无法成功解析，请检查微信 openid 是否有<br>    黑名单    4    该账号在业务侧有过拉黑记录<br>    白名单     5    业务自行有添加过白名单记录<br>行为风险<br>        批量操作    101    存在 ip/设备/环境等因素的聚集性异常<br>    疑似 IP 属性聚集     1011    出现 IP 聚集<br>    疑似 设备属性聚集     1012    出现设备聚集<br>    自动机     103    疑似自动机批量请求<br>    微信登录态无效     104    检查 wxtoken 参数，是否已经失效<br>环境风险<br>        环境异常     201    操作 ip/设备/环境存在异常。当前 ip 为非常用 ip 或恶意 ip 段<br>    疑似 非常用IP请求     2011    当前请求 IP 非该账号常用 IP<br>    疑似 IP 异常     2012    使用 idc 机房 ip 或 使用代理 ip 或 使用恶意 ip<br>    非公网有效 ip     205    传进来的 IP 地址为内网 ip 地址或者 ip 保留地</p>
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
        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("PostTime",$param) and $param["PostTime"] !== null) {
            $this->PostTime = $param["PostTime"];
        }

        if (array_key_exists("AssociateAccount",$param) and $param["AssociateAccount"] !== null) {
            $this->AssociateAccount = $param["AssociateAccount"];
        }

        if (array_key_exists("UserIp",$param) and $param["UserIp"] !== null) {
            $this->UserIp = $param["UserIp"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("RiskType",$param) and $param["RiskType"] !== null) {
            $this->RiskType = $param["RiskType"];
        }
    }
}
