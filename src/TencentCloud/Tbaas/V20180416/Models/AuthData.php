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
namespace TencentCloud\Tbaas\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 用户认证信息
 *
 * @method string getMemberType() 获取<p>成员类型:0个人，1企业</p>
 * @method void setMemberType(string $MemberType) 设置<p>成员类型:0个人，1企业</p>
 * @method string getMemberName() 获取<p>成员名称:个人姓名或企业名称</p>
 * @method void setMemberName(string $MemberName) 设置<p>成员名称:个人姓名或企业名称</p>
 * @method string getMemberArea() 获取<p>成员地域:0大陆、1港澳、2台湾、3外籍</p>
 * @method void setMemberArea(string $MemberArea) 设置<p>成员地域:0大陆、1港澳、2台湾、3外籍</p>
 * @method string getAuthType() 获取<p>实名认证方式:0未知，1有效证件，2财富通，3银行卡，4微信，5手Q</p>
 * @method void setAuthType(string $AuthType) 设置<p>实名认证方式:0未知，1有效证件，2财富通，3银行卡，4微信，5手Q</p>
 * @method string getAuthenticateType() 获取<p>企业认证类型:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
 * @method void setAuthenticateType(string $AuthenticateType) 设置<p>企业认证类型:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
 * @method string getIdCardType() 获取<p>证件类型:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
 * @method void setIdCardType(string $IdCardType) 设置<p>证件类型:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
 * @method string getIdCard() 获取<p>证件号码:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
 * @method void setIdCard(string $IdCard) 设置<p>证件号码:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
 * @method string getOrgCode() 获取<p>组织结构代码:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
 * @method void setOrgCode(string $OrgCode) 设置<p>组织结构代码:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
 * @method string getContact() 获取<p>企业联系人</p>
 * @method void setContact(string $Contact) 设置<p>企业联系人</p>
 * @method string getPassTime() 获取<p>实名认证通过时间</p>
 * @method void setPassTime(string $PassTime) 设置<p>实名认证通过时间</p>
 * @method string getAddress() 获取<p>地址</p>
 * @method void setAddress(string $Address) 设置<p>地址</p>
 */
class AuthData extends AbstractModel
{
    /**
     * @var string <p>成员类型:0个人，1企业</p>
     */
    public $MemberType;

    /**
     * @var string <p>成员名称:个人姓名或企业名称</p>
     */
    public $MemberName;

    /**
     * @var string <p>成员地域:0大陆、1港澳、2台湾、3外籍</p>
     */
    public $MemberArea;

    /**
     * @var string <p>实名认证方式:0未知，1有效证件，2财富通，3银行卡，4微信，5手Q</p>
     */
    public $AuthType;

    /**
     * @var string <p>企业认证类型:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
     */
    public $AuthenticateType;

    /**
     * @var string <p>证件类型:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
     */
    public $IdCardType;

    /**
     * @var string <p>证件号码:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
     */
    public $IdCard;

    /**
     * @var string <p>组织结构代码:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
     */
    public $OrgCode;

    /**
     * @var string <p>企业联系人</p>
     */
    public $Contact;

    /**
     * @var string <p>实名认证通过时间</p>
     */
    public $PassTime;

    /**
     * @var string <p>地址</p>
     */
    public $Address;

    /**
     * @param string $MemberType <p>成员类型:0个人，1企业</p>
     * @param string $MemberName <p>成员名称:个人姓名或企业名称</p>
     * @param string $MemberArea <p>成员地域:0大陆、1港澳、2台湾、3外籍</p>
     * @param string $AuthType <p>实名认证方式:0未知，1有效证件，2财富通，3银行卡，4微信，5手Q</p>
     * @param string $AuthenticateType <p>企业认证类型:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
     * @param string $IdCardType <p>证件类型:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
     * @param string $IdCard <p>证件号码:身份证号/护照/回乡证/台胞证/营业执照号/社会信用代码</p>
     * @param string $OrgCode <p>组织结构代码:0营业执照号认证,1社会信用代码认证,2非盈利机构认证；type=1时才关注这个字段</p>
     * @param string $Contact <p>企业联系人</p>
     * @param string $PassTime <p>实名认证通过时间</p>
     * @param string $Address <p>地址</p>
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
        if (array_key_exists("MemberType",$param) and $param["MemberType"] !== null) {
            $this->MemberType = $param["MemberType"];
        }

        if (array_key_exists("MemberName",$param) and $param["MemberName"] !== null) {
            $this->MemberName = $param["MemberName"];
        }

        if (array_key_exists("MemberArea",$param) and $param["MemberArea"] !== null) {
            $this->MemberArea = $param["MemberArea"];
        }

        if (array_key_exists("AuthType",$param) and $param["AuthType"] !== null) {
            $this->AuthType = $param["AuthType"];
        }

        if (array_key_exists("AuthenticateType",$param) and $param["AuthenticateType"] !== null) {
            $this->AuthenticateType = $param["AuthenticateType"];
        }

        if (array_key_exists("IdCardType",$param) and $param["IdCardType"] !== null) {
            $this->IdCardType = $param["IdCardType"];
        }

        if (array_key_exists("IdCard",$param) and $param["IdCard"] !== null) {
            $this->IdCard = $param["IdCard"];
        }

        if (array_key_exists("OrgCode",$param) and $param["OrgCode"] !== null) {
            $this->OrgCode = $param["OrgCode"];
        }

        if (array_key_exists("Contact",$param) and $param["Contact"] !== null) {
            $this->Contact = $param["Contact"];
        }

        if (array_key_exists("PassTime",$param) and $param["PassTime"] !== null) {
            $this->PassTime = $param["PassTime"];
        }

        if (array_key_exists("Address",$param) and $param["Address"] !== null) {
            $this->Address = $param["Address"];
        }
    }
}
